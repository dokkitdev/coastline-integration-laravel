<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class SentPostAuditAttachment extends Model
{
    use ModelTrait;

    protected $fillable = [
        'simpro_job_id',
        'simpro_attachment_id',
    ];

    protected $hidden = ['pivot'];
}
