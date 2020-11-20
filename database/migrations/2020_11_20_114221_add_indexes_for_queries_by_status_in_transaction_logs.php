<?php

use Illuminate\Database\Migrations\Migration;

class AddIndexesForQueriesByStatusInTransactionLogs extends Migration
{
    public $withinTransaction = false;

    public function up()
    {
        DB::statement('CREATE INDEX CONCURRENTLY handle_status_idx ON transaction_logs (handle_status);');

        DB::statement('CREATE INDEX CONCURRENTLY cp12_job_idx ON transaction_logs (cp12_job);');
    }

    public function down()
    {
    }
}
