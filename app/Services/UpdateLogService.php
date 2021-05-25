<?php

namespace App\Services;

use App\ApiClients\SimproApiClient;
use App\Models\UpdateLog;
use App\Repositories\UpdateLogRepository;
use Exception;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproApiClient $simproClient
 * @property UpdateLogRepository $repository
 * @mixin UpdateLogRepository
 */
class UpdateLogService extends EntityService
{
    protected $transactionLogService;
    protected $simproClient;
    protected $companyId;
    protected $customerId;

    public function __construct()
    {
        $this->setRepository(UpdateLogRepository::class);

        $this->companyId = (int) config('app.simpro_company_id');
        $this->customerId = (int) config('app.simpro_customer_id');
        $this->simproClient = app(SimproApiClient::class);
        $this->transactionLogService = app(TransactionLogService::class);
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
        }

    }

    protected function saveAllCP12AttachmentsJobs()
    {
        $page = 1;

        do {
            $transactionsLogs = $this->transactionLogService->search([
                'status' => Response::HTTP_OK,
                'handler' => 'GetJob',
                'page' => $page,
                'per_page' => 1000,
                'order_by' => 'id',
            ]);

            foreach ($transactionsLogs['data'] as $transactionsLog) {
                $job = $transactionsLog['response'];

                $costCenter = $this->filterCostCenter($job['Sections'], 56);

                if (($job['Customer']['ID'] === $this->customerId) && ($job['Stage'] === 'Archived') && $costCenter) {
                    $this->repository->updateOrCreate([
                        'original_id' => $transactionsLog['job_id'],
                        'type' => UpdateLog::TYPE_CP12_ATTACHMENTS
                    ], []);
                }
            }

            $page++;
            $lastPage = $transactionsLogs['last_page'];
        } while ($lastPage >= $page);
    }

    public function handleCP12AttachmentsJobs()
    {
        $customFieldId = 4;

        $updateLogs = $this->searchByType(UpdateLog::TYPE_CP12_ATTACHMENTS);

        foreach ($updateLogs['data'] as $updateLog) {
            try {
                $job = $this->simproClient->getJob($this->companyId, $updateLog['original_id']);

                $site = $this->simproClient->getSite($this->companyId, $job['Site']['ID'], $job['ID']);

                $this->delete($updateLog['id']);
            } catch (Exception $e) {
                $this->error($updateLog['id'], $e);
            }
        }
    }

    protected function searchByType($type)
    {
        return $this->search([
            'type' => $type,
            'handle_status' => UpdateLog::HANDLE_STATUS_NEW,
            'page' => 1,
            'per_page' => 1000,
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
}
