<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    use ModelTrait;

    protected $fillable = [
        'service_connect_id',
        'job_id',
        'request',
        'response',
        'status',
        'date',
        'handler',
        'handle_status',
        'cp12_job',
        'cp12_job_result'
    ];

    protected $hidden = ['pivot'];

    protected $casts = [
        'request' => 'array',
        'response' => 'array',
        'cp12_job_result' => 'array'
    ];
}
