<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogsTableCreate extends Migration
{
    public function up()
    {
        Schema::create('update_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('original_id');
            $table->string('type');
            $table->enum('handle_status', ['new', 'error'])->default('new');
            $table->json('handle_result')->nullable();
            $table->timestamps();

            $table->unique([
                'original_id',
                'type'
            ]);
        });
    }

    public function down()
    {
        Schema::dropIfExists('update_logs');
    }
}
