<?php

namespace App\Console\Commands;

use App\Services\TransactionLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateHooksTransactions extends Command
{
    protected $signature = 'transactions:update-hooks';

    protected $description = 'Update hooks transactions';

    public function handle()
    {
        $date = Carbon::now()->subDays(5);

        return (bool) app(TransactionLogService::class)->updateOldHooks($date);
    }
}
