<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class SimproWebhook extends Model
{
    use ModelTrait;

    protected $fillable = [
        'action',
        'test_id',
        'company_id',
        'job_id',
        'status'
    ];

    protected $hidden = ['pivot'];

    public function transaction_logs()
    {
        return $this->hasMany(TransactionLog::class);
    }
}
