<?php

namespace App\Services;

use App\ApiClients\SimproApiClient;
use App\Jobs\SendMailJob;
use App\Mails\EICRAttachmentsMail;
use App\Repositories\EicrSiteAttachmentsHistoryRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RonasIT\Support\Services\EntityService;

/**
 * @property SimproApiClient $simproClient
 * @mixin EicrSiteAttachmentsHistoryRepository
 */
class EicrSiteAttachmentsHistoryService extends EntityService
{
    protected $simproClient;
    protected $companyId;
    protected $customerId;

    public function __construct()
    {
        $this->setRepository(EicrSiteAttachmentsHistoryRepository::class);

        $this->companyId = (int) config('app.simpro_company_id');
        $this->customerId = (int) config('app.simpro_customer_id');
        $this->simproClient = app(SimproApiClient::class);
    }

    public function eicrSiteAttachments()
    {
        $history = $this->repository->last();

        if ($history && ($history['sites_pulled_at'] === now()->format('Y-m-d'))) {
            return true;
        }

        $ifModifiedSince = $history ? Carbon::parse($history['sites_pulled_at'])->startOfDay()->rawFormat('D, d M Y H:i:s \G\M\T') : now()->subDay()->startOfDay()->rawFormat('D, d M Y H:i:s \G\M\T');

        try {
            $sitePages = $this->simproClient->getAsGenerator("companies/{$this->companyId}/sites/", [
                'Customers.ID' => $this->customerId,
                'columns' => 'ID,Name,CustomFields'
            ], ['If-Modified-Since' => $ifModifiedSince]);

            $count = 0;

            foreach ($sitePages as $sites) {
                foreach ($sites as $site) {
                    $count++;
                    try {
                        $customField = $this->filterCustomField($site['CustomFields'], 4);

                        if ($customField && $customField['Value']) {
                            $siteAttachments = $this->simproClient->getSiteAttachments($this->companyId, $site['ID'], 0);

                            $attachment = $this->findSiteAttachment($siteAttachments, ['VOID', 'EIC', 'EICR'], $ifModifiedSince);

                            if ($attachment) {
                                $file = $this->simproClient->downloadSiteAttachment($this->companyId, $site['ID'], $attachment['ID'], 0);

                                $explodedFilename = explode('.', $file['Filename']);
                                $extension = last($explodedFilename);
                                $date = Carbon::parse($file['DateAdded'])->format('Ymd');
                                $name = "{$customField['Value']}-{$date}-EICR.{$extension}";
                                Storage::put($name, base64_decode($file['Base64Data']));

                                $mail = new EICRAttachmentsMail([
                                    'customer.satisfactionsurvey@coastlinehousing.co.uk',
                                    'ingest+coastline@tcwin.co.uk'
                                ], [
                                    'name' => $name,
                                ]);
                                dispatch(new SendMailJob($mail));
                            }
                        }
                    } catch (Exception $e) {
                        report($e);
                    }
                }
            }
        } catch (Exception $e) {
            report($e);
        }

        try {
            $this->repository->create([
                'sites_pulled_at' => Carbon::parse($ifModifiedSince)->addDay()->format('Y-m-d'),
                'sites_count' => $count,
            ]);
        } catch (Exception $e) {
            report($e);
        }
    }

    protected function filterCustomField($customFields, $customFieldId)
    {
        return collect($customFields)->first(function ($value) use ($customFieldId) {
            return Arr::get($value, 'CustomField.ID') === $customFieldId;
        });
    }

    protected function findSiteAttachment($attachments, $needles, $ifModifiedSince)
    {
        return collect($attachments)->first(function ($attachment) use ($needles, $ifModifiedSince) {
            $dateAdded = Carbon::parse($attachment['DateAdded'])->format('Y-m-d');
            $dateModified = Carbon::parse($ifModifiedSince)->format('Y-m-d');

            return Str::contains($attachment['Filename'], $needles) && ($dateAdded === $dateModified);
        });
    }
}
