<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBudgetCodeTable extends Migration
{
    public function up()
    {
        Schema::create('budget_codes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('work_stream');
            $table->string('external_id');
        });

        $json = file_get_contents('storage/app/budget_codes.json');
        $budgetCodes = json_decode($json, true);

        DB::table('budget_codes')->insert($budgetCodes);
    }

    public function down()
    {
        Schema::dropIfExists('budget_codes');
    }
}
