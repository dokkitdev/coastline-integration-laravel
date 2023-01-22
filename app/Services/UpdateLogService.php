<?php

namespace App\Services;

use App\ApiClients\SimproApiClient;
use App\Jobs\SendMailJob;
use App\Mails\CP12AttachmentsMail;
use App\Mails\EICRAttachmentsMail;
use App\Models\UpdateLog;
use App\Repositories\UpdateLogRepository;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\ExpectationFailedException;
use RonasIT\Support\Services\EntityService;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproApiClient $simproClient
 * @property SimproService $simproService
 * @property UpdateLogRepository $repository
 * @mixin UpdateLogRepository
 */
class UpdateLogService extends EntityService
{
    protected $transactionLogService;
    protected $simproClient;
    protected $simproService;
    protected $companyId;
    protected $customerId;

    public function __construct()
    {
        $this->setRepository(UpdateLogRepository::class);

        $this->companyId = (int) config('app.simpro_company_id');
        $this->customerId = (int) config('app.simpro_customer_id');
        $this->simproClient = app(SimproApiClient::class);
        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);
    }

    public function search($filters)
    {
        return $this->repository
            ->searchQuery($filters)
            ->filterBy('type')
            ->filterBy('handle_status')
            ->getSearchResults();
    }

    public function saveAll($type)
    {
        switch ($type) {
            case UpdateLog::TYPE_CP12_ATTACHMENTS:
                $this->saveAllCP12AttachmentsJobs();
                break;
            case UpdateLog::TYPE_EICR_FILES_SITES:
                $this->saveAllEICRFilesSites();
                break;
            case UpdateLog::TYPE_EICR_CRON_JOB:
                $this->saveAllEICRCRONJobSites();
                break;
        }
    }

    public function saveAllEICRCRONJobSites()
    {
        $sitePages = $this->simproClient->getAsGenerator("companies/{$this->companyId}/sites/", [
            'Customers.ID' => $this->customerId,
            'columns' => 'ID,Name,CustomFields'
        ]);

        foreach ($sitePages as $sites) {
            foreach ($sites as $site) {
                $customField = $this->filterCustomField($site['CustomFields'], 4);

                $this->repository->updateOrCreate([
                    'original_id' => $site['ID'],
                    'type' => UpdateLog::TYPE_EICR_CRON_JOB
                ], [
                    'handle_status' => UpdateLog::HANDLE_STATUS_NEW,
                    'data' => [
                        'uprn' => Arr::get($customField, 'Value'),
                        'name' => Arr::get($site, 'Name')
                    ]
                ]);
            }
        }
    }

    public function handleEICRCRONJobSites()
    {
        $updateLogs = $this->searchByType(UpdateLog::TYPE_EICR_CRON_JOB);

        foreach ($updateLogs['data'] as $updateLog) {
            try {
                $hasFile = false;

                $uprn = $updateLog['data']['uprn'];

                if ($uprn) {
                    $siteAttachments = $this->simproClient->getSiteAttachments($this->companyId, $updateLog['original_id'], 0);

                    $attachment = $this->findSiteAttachment($siteAttachments, [
                        'VOID', 'EIC', 'EICR',
                        'dpn',
                        'Elect Certs',
                        'elec',
                        'DPN',
                        'DCN',
                        'IMN',
                        'ECR',
                        'Electrical Cert',
                        'Electric',
                        'Cert',
                        'Certificate',
                        'Electrical Install',
                    ]);

                    if ($attachment) {
                        $file = $this->simproClient->downloadSiteAttachment($this->companyId, $updateLog['original_id'], $attachment['ID'], 0);

                        $explodedFilename = explode('.', $file['Filename']);
                        $extension = last($explodedFilename);
                        $date = Carbon::parse($file['DateAdded'])->format('Ymd');
                        $name = "{$uprn}-{$date}-EICR.{$extension}";
                        Storage::put($name, base64_decode($file['Base64Data']));

                        $mail = new EICRAttachmentsMail([
                            'customer.satisfactionsurvey@coastlinehousing.co.uk',
                            'ingest+coastline@tcwin.co.uk'
                        ], [
                            'name' => $name,
                        ]);
                        dispatch(new SendMailJob($mail));

                        $hasFile = true;
                    }
                }

                $this->update($updateLog['id'], [
                    'handle_status' => UpdateLog::HANDLE_STATUS_COMPLETE,
                    'handle_result' => [
                        'has_file' => $hasFile
                    ]
                ]);
            } catch (Exception $e) {
                $this->error($updateLog['id'], $e);
                if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                    throw $e;
                }
            }
        }
    }

    public function saveAllEICRFilesSites()
    {
        $sitePages = $this->simproClient->getAsGenerator("companies/{$this->companyId}/sites/", [
            'Customers.ID' => $this->customerId,
            'columns' => 'ID,CustomFields'
        ]);

        foreach ($sitePages as $sites) {
            foreach ($sites as $site) {
                $customField = $this->filterCustomField($site['CustomFields'], 4);

                if ($customField && $customField['Value']) {
                    $this->repository->updateOrCreate([
                        'original_id' => $site['ID'],
                        'type' => UpdateLog::TYPE_EICR_FILES_SITES
                    ], [
                        'handle_status' => UpdateLog::HANDLE_STATUS_NEW,
                        'data' => [
                            'uprn' => $customField['Value']
                        ]
                    ]);
                }
            }
        }
    }

    public function handleEICRFilesSites()
    {
        $files = Storage::allFiles();

        $updateLogs = $this->searchByType(UpdateLog::TYPE_EICR_FILES_SITES);

        foreach ($updateLogs['data'] as $updateLog) {
            try {
                $uprn = $updateLog['data']['uprn'];

                $filteredFiles = [];

                foreach ($files as $file) {
                    if (Str::startsWith($file, $uprn)) {
                        $filteredFiles[] = $file;
                    }
                }

                if ($filteredFiles) {
                    foreach ($filteredFiles as $filteredFile) {
                        $fileContent = Storage::get($filteredFile);

                        $this->simproClient->postSiteAttachment($this->companyId, $updateLog['original_id'], 0, [
                            'Filename' => $filteredFile,
                            'Base64Data' => base64_encode($fileContent),
                            'Public' => true,
                        ]);
                    }
                }

                $this->update($updateLog['id'], [
                    'handle_status' => UpdateLog::HANDLE_STATUS_COMPLETE,
                    'handle_result' => [
                        'files' => $filteredFiles
                    ]
                ]);
            } catch (Exception $e) {
                $this->error($updateLog['id'], $e);
                if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                    throw $e;
                }
            }
        }
    }

    public function saveAllCP12AttachmentsJobs()
    {
        $date = now()->subMonths(14)->format('Y-m-d');

        $jobPages = $this->simproClient->getAsGenerator(
            "companies/{$this->companyId}/jobs/", [
                'Stage' => 'Archived',
                'Customer.ID' => $this->customerId,
                'CompletedDate' => "gt({$date})"
            ]
        );

        foreach ($jobPages as $jobs) {
            foreach ($jobs as $job) {
                $this->repository->updateOrCreate([
                    'original_id' => $job['ID'],
                    'type' => UpdateLog::TYPE_CP12_ATTACHMENTS
                ], [
                    'handle_status' => UpdateLog::HANDLE_STATUS_NEW
                ]);
            }
        }
    }

    public function handleCP12AttachmentsJobs()
    {
        $updateLogs = $this->searchByType(UpdateLog::TYPE_CP12_ATTACHMENTS);

        foreach ($updateLogs['data'] as $updateLog) {
            try {
                $isSent = false;

                $job = $this->simproClient->getJob($this->companyId, $updateLog['original_id']);

                $costCenter = $this->filterCostCenter($job['Sections'], 56);

                if ($costCenter) {
                    $site = $this->simproClient->getSite($this->companyId, $job['Site']['ID'], $job['ID']);

                    $uprnCustomField = $this->filterCustomField($site['CustomFields'], 4);

                    if ($uprnCustomField && $uprnCustomField['Value']) {
                        $jobAttachments = $this->simproClient->getJobAttachments($this->companyId, $job['ID']);

                        $foundAttachments = $this->simproService->findFiles($jobAttachments, "record_for_job_no_{$job['ID']}_");

                        if ($foundAttachments) {
                            foreach ($foundAttachments as $attachment) {
                                $file = $this->simproClient->downloadJobAttachment($this->companyId, $job['ID'], $attachment['ID']);

                                $explodedFilename = explode('.', $file['Filename']);
                                $extension = last($explodedFilename);
                                $date = Carbon::parse($file['DateAdded'])->format('Ymd');
                                $name = "{$uprnCustomField['Value']}-{$date}-CP12.{$extension}";
                                Storage::put($name, base64_decode($file['Base64Data']));

                                $mail = new CP12AttachmentsMail(['customer.satisfactionsurvey@coastlinehousing.co.uk'], [
                                    'name' => $name,
                                ]);
                                dispatch(new SendMailJob($mail));
                            }

                            $isSent = true;
                        }
                    }
                }

                $this->update($updateLog['id'], [
                    'handle_status' => UpdateLog::HANDLE_STATUS_COMPLETE,
                    'handle_result' => [
                        'sent' => $isSent
                    ]
                ]);
            } catch (Exception $e) {
                $this->error($updateLog['id'], $e);
                if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                    throw $e;
                }
            }
        }
    }

    protected function searchByType($type)
    {
        return $this->search([
            'type' => $type,
            'handle_status' => UpdateLog::HANDLE_STATUS_READY,
            'page' => 1,
            'per_page' => 500,
            'order_by' => 'id',
        ]);
    }

    protected function error($updateLogId, $e)
    {
        $this->update($updateLogId, [
            'handle_status' => UpdateLog::HANDLE_STATUS_ERROR,
            'handle_result' => [
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ]);

        report($e);
    }

    protected function filterCostCenter($jobSections, $costCenterId)
    {
        return collect($jobSections)->first(function ($value) use ($costCenterId) {
            return Arr::get($value, 'CostCenters.0.CostCenter.ID') === $costCenterId;
        });
    }

    public function filterCustomField($customFields, $customFieldId)
    {
        return collect($customFields)->first(function ($value) use ($customFieldId) {
            return Arr::get($value, 'CustomField.ID') === $customFieldId;
        });
    }

    public function findSiteAttachment($attachments, $needles)
    {
        return collect($attachments)->first(function ($attachment) use ($needles) {
            return Str::contains($attachment['Filename'], $needles);
        });
    }
}
