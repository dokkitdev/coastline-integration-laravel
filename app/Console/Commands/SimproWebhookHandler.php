<?php

namespace App\Console\Commands;

use App\ApiClients\SimproApiClient;
use App\Services\SimproService;
use App\Services\TransactionLogService;
use Illuminate\Console\Command;
use Exception;
use Illuminate\Support\Arr;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproService $simproService
 * @property SimproApiClient $simproApiClient
 */
class SimproWebhookHandler extends Command
{
    protected $signature = 'simpro:handle';

    protected $description = 'Simpro webhook handler';

    protected $simproService;
    protected $simproApiClient;
    protected $transactionLogService;

    public function handle()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);
        $this->simproApiClient = app(SimproApiClient::class);

        $this->retry();

        $this->processing('job.created', 'response.reference.jobID');

        $this->processing('job.updated', 'id');

        $this->processing('job.deleted', 'response.reference.jobID');

        $this->processing('job.schedule.created', 'response.reference.scheduleID');

        return true;
    }

    protected function processing($action, $sortBy)
    {
        $webhooks = $this->transactionLogService->getWebhooksForHandle($action, 200);

        $webhooks->sortBy($sortBy)
            ->each(function ($transactionLog) use ($action) {
                if (config('app.simpro_job_do') === true) {
                    try {
                        $handle = true;
                        if (($action === 'job.updated' || $action === 'job.deleted') &&
                            !$this->transactionLogService->createdWebhookHandled($transactionLog['job_id'])) {
                            $handle = false;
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
                        'cp12_job' => TransactionLogService::CP12_JOB_ERROR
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

                    if (Arr::has($transactionLog, 'request.DueDate')) {
                        $orderData['DueDate'] = $transactionLog['request']['DueDate'];
                    }

                    if (Arr::has($transactionLog, 'request.DueTime')) {
                        $orderData['DueTime'] = $transactionLog['request']['DueTime'];
                    }

                    $result = $this->simproApiClient->patchJob($companyId, $jobId, $orderData);
                }

                if ($transactionLog['handler'] === 'PatchJobCustomField') {
                    $customFieldId = 10;
                    $value = $transactionLog['request']['Value'];
                    $result = $this->simproApiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value);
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
