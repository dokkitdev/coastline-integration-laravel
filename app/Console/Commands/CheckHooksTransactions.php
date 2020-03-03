<?php

namespace App\Console\Commands;

use App\Services\TransactionLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckHooksTransactions extends Command
{
    protected $signature = 'transactions:check-hooks';

    protected $description = 'Check hooks transactions';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $service = app(TransactionLogService::class);

        $date = Carbon::now()->subDays(5);

        $service->checkOldHooks($date);

        return true;
    }
}
