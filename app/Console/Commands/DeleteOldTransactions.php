<?php

namespace App\Console\Commands;

use App\Services\TransactionLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteOldTransactions extends Command
{
    protected $signature = 'transactions:clear-old';

    protected $description = 'Delete old transactions';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $service = app(TransactionLogService::class);

        $date = Carbon::now()->subMonths(6);

        $service->deleteOld($date);

        return true;
    }
}
