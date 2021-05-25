<?php

namespace App\Console\Commands;

use App\Services\UpdateLogService;
use Illuminate\Console\Command;

class SaveToUpdateLog extends Command
{
    protected $signature = 'transactions:save-to-update-log {type}';

    protected $description = 'Save Transactions to UpdateLog';

    public function handle()
    {
        $type = $this->argument('type');

        app(UpdateLogService::class)->saveAll($type);

        $this->line("Transactions type {$type} saved");
    }
}
