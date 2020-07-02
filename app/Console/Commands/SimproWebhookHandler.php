<?php

namespace App\Console\Commands;

use App\ApiClients\ServiceConnectApiClient;
use App\ApiClients\SimproApiClient;
use App\Services\SimproService;
use App\Services\TransactionLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Exception;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproService $simproService
 * @property SimproApiClient $simproApiClient
 * @property ServiceConnectApiClient $serviceConnectApiClient
 */
class SimproWebhookHandler extends Command
{
    protected $signature = 'simpro:handle';

    protected $description = 'Simpro webhook handler';

    protected $simproService;
    protected $simproApiClient;
    protected $transactionLogService;
    protected $serviceConnectApiClient;

    public function handle()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);
        $this->simproApiClient = app(SimproApiClient::class);
        $this->serviceConnectApiClient = app(ServiceConnectApiClient::class);

        $this->cp12Reparse();

        $this->retry();

        $this->processing('job.created', 'response.reference.jobID');

        $this->processing('job.updated', 'id');

        $this->processing('job.deleted', 'response.reference.jobID');

        $this->processing('job.schedule.created', 'response.reference.scheduleID');

        return true;
    }

    protected function cp12Reparse()
    {
        if (config('app.cp12_job_reparse') === false) {
            return true;
        }

        $webhooks = $this->transactionLogService->getForCp12Reparse();

        $webhooks->each(function ($transactionLog) {
            try {
                $result = $this->simproService->doCP12Job($transactionLog);

                $transactionStatus = ($result) ? TransactionLogService::CP12_JOB_SUCCESS : TransactionLogService::CP12_JOB_FALSE;

                $this->transactionLogService->update($transactionLog->id, [
                    'cp12_job' => $transactionStatus
                ]);
            } catch (Exception $e) {
                report($e);
                $this->transactionLogService->update($transactionLog->id, [
                    'cp12_job' => TransactionLogService::CP12_JOB_ERROR,
                    'cp12_job_result' => ['error' => $e->getMessage()]
                ]);
            }
        });

        return true;
    }

    protected function processing($action, $sortBy)
    {
        $webhooks = $this->transactionLogService->getWebhooksForHandle($action, 200);

        $webhooks->sortBy($sortBy)
            ->each(function ($transactionLog) use ($action) {
                try {
                    if (($action === 'job.updated') && empty($transactionLog['cp12_job'])) {
                        $result = $this->simproService->doCP12Job($transactionLog);

                        $transactionStatus = ($result) ? TransactionLogService::CP12_JOB_SUCCESS : TransactionLogService::CP12_JOB_FALSE;

                        $this->transactionLogService->update($transactionLog->id, [
                            'cp12_job' => $transactionStatus
                        ]);
                    }
                } catch (Exception $e) {
                    report($e);
                    $this->transactionLogService->update($transactionLog->id, [
                        'cp12_job' => TransactionLogService::CP12_JOB_ERROR,
                        'cp12_job_result' => ['error' => $e->getMessage()]
                    ]);
                }

                if (config('app.simpro_job_do') === true) {
                    try {
                        $handle = true;
                        if (($action === 'job.updated') || ($action === 'job.deleted')) {
                            if (!$this->transactionLogService->createdWebhookHandled($transactionLog['job_id'])) {
                                $handle = false;
                                $dateEdge = Carbon::now()->subMinutes(20);
                                if ($transactionLog['created_at'] < $dateEdge->format('Y-m-d H:i:s')) {
                                    $this->transactionLogService->update($transactionLog->id, [
                                        'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
                                    ]);
                                }
                            }
                        }

                        if ($handle && $this->transactionLogService->retryTransactionExists($transactionLog['job_id'])) {
                            $handle = false;
                        }

                        if ($handle) {
                            if ($this->simproService->checkJobsCustomer($transactionLog)) {
                                $this->simproService->webhookHandler($transactionLog);

                                $transactionStatus = TransactionLogService::HANDLE_STATUS_SUCCESS;
                            } else {
                                $transactionStatus = TransactionLogService::HANDLE_STATUS_WRONG_CUSTOMER;
                            }

                            $this->transactionLogService->update($transactionLog->id, [
                                'handle_status' => $transactionStatus
                            ]);
                        }

                    } catch (Exception $e) {
                        report($e);
                        $this->transactionLogService->update($transactionLog->id, [
                            'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
                        ]);
                    }
                } else {
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => TransactionLogService::HANDLE_STATUS_TURNED_OFF
                    ]);
                }
            });
    }

    public function retry()
    {
        $transactionLogs = $this->transactionLogService->getForRetry();

        $transactionLogs->each(function ($transactionLog) {
            try {
                $companyId = 0;
                $jobId = $transactionLog['job_id'];

                if ($transactionLog['handler'] === 'PatchJob') {
                    $orderData['PrimaryOrderNumber'] = $transactionLog['request']['OrderNo'];

                    $result = $this->simproApiClient->patchJob($companyId, $jobId, $orderData);
                }

                if (($transactionLog['handler'] === 'PatchJobCustomField_9') || ($transactionLog['handler'] === 'PatchJobCustomField_10')) {
                    $exploded = explode('_', $transactionLog['handler']);
                    $customFieldId = $exploded[1];
                    $value = $transactionLog['request']['Value'];
                    $result = $this->simproApiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value);
                }

                if ($transactionLog['handler'] === 'SalesOrderPatch') {
                    $data = $transactionLog['request'];

                    $result = $this->serviceConnectApiClient->salesOrderPatch($data, $jobId);
                }

                if (empty($result)) {
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => null
                    ]);
                }
            } catch (Exception $e) {
                report($e);
            }
        });
    }
}
