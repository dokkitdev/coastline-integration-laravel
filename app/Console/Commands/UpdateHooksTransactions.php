<?php

namespace App\Console\Commands;

use App\Services\TransactionLogService;
use Illuminate\Console\Command;

class UpdateHooksTransactions extends Command
{
    protected $signature = 'transactions:update-hooks';

    protected $description = 'Update hooks transactions';

    public function handle()
    {
        $service = app(TransactionLogService::class);

        if ($service->countUpdateHooks() > config('app.count_webhooks_handle')) {
            $lastHook = $service->getLastHook(config('app.count_webhooks_handle'))->last();

            return (bool) $service->updateOldHooks($lastHook->id);
        }

        return true;
    }
}
