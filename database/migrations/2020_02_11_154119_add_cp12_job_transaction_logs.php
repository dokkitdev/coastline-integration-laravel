<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCp12JobTransactionLogs extends Migration
{
    public function up()
    {
        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->string('cp12_job')->nullable();
            $table->json('cp12_job_result')->nullable();
        });
    }

    public function down()
    {
        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->dropColumn('cp12_job');
            $table->dropColumn('cp12_job_result');
        });
    }
}
