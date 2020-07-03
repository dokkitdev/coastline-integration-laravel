<?php

use Illuminate\Database\Migrations\Migration;

class AddIndexesForMetabaseFiltering extends Migration
{
    public $withinTransaction = false;

    public function up()
    {
        DB::statement('CREATE INDEX CONCURRENTLY handler_idx ON transaction_logs (handler);');

        DB::statement('CREATE INDEX CONCURRENTLY status_idx ON transaction_logs (status);');

        DB::statement('CREATE INDEX CONCURRENTLY created_at_cast_idx ON transaction_logs (CAST(created_at AS date));');
    }

    public function down()
    {
    }
}
