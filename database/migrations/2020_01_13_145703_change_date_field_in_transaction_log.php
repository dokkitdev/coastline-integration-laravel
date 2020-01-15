<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeDateFieldInTransactionLog extends Migration
{
    public function up()
    {
        DB::statement(
            "ALTER TABLE transaction_logs ALTER COLUMN date SET DATA TYPE timestamp(0)
            USING to_timestamp(date, 'Dy, DD Mon YYYY HH24:MI:SS');");
    }

    public function down()
    {
        Schema::table('transaction_log', function (Blueprint $table) {
            $table->string('date')->nullable()->change();
        });
    }
}
