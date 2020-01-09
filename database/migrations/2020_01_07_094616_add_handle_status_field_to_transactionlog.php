<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHandleStatusFieldToTransactionlog extends Migration
{
    public function up()
    {
        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->string('handle_status')->nullable();
        });
    }

    public function down()
    {
        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->dropColumn('handle_status');
        });
    }
}
