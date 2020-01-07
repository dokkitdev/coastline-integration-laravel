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

    public function __construct()
    {
        parent::__construct();

        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);
    }

    public function handle()
    {
        $webhooks = $this->transactionLogService->getWebhooksForHandle();

        $this->processing($webhooks, 'job.created', 'response.reference.jobID');

        $this->processing($webhooks, 'job.updated', 'id');

        return true;
    }

    protected function processing($webhooks, $action, $sortBy)
    {
        $webhooks->filter(function ($transactionLog) use ($action) {
            return $transactionLog->response['ID'] === $action;
        })
            ->sortBy($sortBy)
            ->each(function ($transactionLog) {

                try {
                    $this->simproService->webhookHandler($transactionLog);
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => TransactionLogService::HANDLE_STATUS_SUCCESS
                    ]);
                } catch (Exception $e) {
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
                    ]);
                }

            });
    }
}
