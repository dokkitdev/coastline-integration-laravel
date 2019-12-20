<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use RonasIT\Support\Traits\MigrationTrait;

class CreateTransactionLogsTable extends Migration
{
    use MigrationTrait;

    public function up()
    {
        DB::beginTransaction();

        $this->createTable();

        DB::commit();
    }

    public function down()
    {
        DB::beginTransaction();

        Schema::drop('transaction_logs');

        DB::commit();
    }

    public function createTable()
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('simpro_webhook_id');
            $table->foreign('simpro_webhook_id')->references('id')->on('simpro_webhooks');
            $table->json('request')->nullable();
            $table->json('response')->nullable();
            $table->integer('status');
            $table->string('date')->nullable();
            $table->string('handler');
            $table->timestamps();
        });
    }
}
