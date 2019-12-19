<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use RonasIT\Support\Traits\MigrationTrait;

class CreateSimproWebhooksTable extends Migration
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

        Schema::drop('simpro_webhooks');

        DB::commit();
    }

    public function createTable()
    {
        Schema::create('simpro_webhooks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('action');
            $table->integer('test_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('job_id')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }
}
