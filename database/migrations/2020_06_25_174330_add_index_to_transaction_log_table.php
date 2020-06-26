<?php

use Illuminate\Database\Migrations\Migration;

class AddIndexToTransactionLogTable extends Migration
{
    public $withinTransaction = false;

    public function up()
    {
        DB::statement('CREATE INDEX CONCURRENTLY job_id_idx ON transaction_logs (job_id);');
    }

    public function down()
    {
    }
}
