<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class UpdateLog extends Model
{
    use ModelTrait;

    const HANDLE_STATUS_NEW = 'new';
    const HANDLE_STATUS_READY = 'ready';
    const HANDLE_STATUS_ERROR = 'error';
    const HANDLE_STATUS_COMPLETE= 'complete';

    const TYPE_CP12_ATTACHMENTS = 'cp12_attachments';
    const TYPE_EICR_FILES_SITES = 'eicr_files_sites';
    const TYPE_EICR_CRON_JOB = 'eicr_cron_job';

    protected $fillable = [
        'original_id',
        'type',
        'handle_status',
        'handle_result',
        'data'
    ];

    protected $hidden = ['pivot'];

    protected $casts = [
        'handle_result' => 'array',
        'data' => 'array',
    ];
}
