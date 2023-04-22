<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class SentPostAuditAttachmentsTableCreate extends Migration
{
    public function up()
    {
        Schema::create('sent_post_audit_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();

            $table->integer('simpro_job_id');
            $table->string('simpro_attachment_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sent_post_audit_attachments');
    }
}
