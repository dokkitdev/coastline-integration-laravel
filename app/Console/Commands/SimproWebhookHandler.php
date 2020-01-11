<?php

namespace App\Console\Commands;

use App\Services\SimproService;
use App\Services\TransactionLogService;
use Illuminate\Console\Command;
use Exception;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproService $simproService
 */
class SimproWebhookHandler extends Command
{
    protected $signature = 'simpro:handle';

    protected $description = 'Simpro webhook handler';

    protected $simproService;
    protected $transactionLogService;

    public function handle()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);

        $this->processing('job.created', 'response.reference.jobID');

        $this->processing('job.updated', 'id');

        $this->processing('job.deleted', 'response.reference.jobID');

        $this->processing('job.schedule.created', 'response.reference.scheduleID');

        return true;
    }

    protected function processing($action, $sortBy)
    {
        $webhooks = $this->transactionLogService->getWebhooksForHandle($action);

        $webhooks->sortBy($sortBy)
            ->each(function ($transactionLog) {
                try {
                    if ($this->simproService->checkJobsCustomer($transactionLog)) {
                        $this->simproService->webhookHandler($transactionLog);
                        $this->transactionLogService->update($transactionLog->id, [
                            'handle_status' => TransactionLogService::HANDLE_STATUS_SUCCESS
                        ]);
                    } else {
                        $this->transactionLogService->update($transactionLog->id, [
                            'handle_status' => TransactionLogService::HANDLE_STATUS_WRONG_CUSTOMER
                        ]);
                    }
                } catch (Exception $e) {
                    report($e);
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
                    ]);
                }
            });
    }
}
