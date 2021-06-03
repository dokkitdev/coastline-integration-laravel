<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class EicrSiteAttachmentsHistoryCreate extends Migration
{
    public function up()
    {
        Schema::create('eicr_site_attachments_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->date('sites_pulled_at');
            $table->integer('sites_count');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('eicr_site_attachments_histories');
    }
}
