<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    use ModelTrait;

    protected $fillable = [
        'simpro_webhook_id',
        'request',
        'response',
        'status',
        'date',
        'handler',
    ];

    protected $hidden = ['pivot'];

    protected $casts = [
        'request' => 'array',
        'response' => 'array',
    ];

    public function simpro_webhook()
    {
        return $this->belongsTo(SimproWebhook::class);
    }
}
