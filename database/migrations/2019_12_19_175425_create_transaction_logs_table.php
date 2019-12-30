<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use RonasIT\Support\Traits\MigrationTrait;

class CreateTransactionLogsTable extends Migration
{
    use MigrationTrait;

    public function up()
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('job_id')->nullable();
            $table->string('service_connect_id')->nullable();
            $table->json('request')->nullable();
            $table->json('response')->nullable();
            $table->integer('status');
            $table->string('date')->nullable();
            $table->string('handler');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::drop('transaction_logs');
    }
}
