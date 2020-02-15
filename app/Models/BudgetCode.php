<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class BudgetCode extends Model
{
    use ModelTrait;

    protected $fillable = [
        'code_id',
        'name',
        'work_stream',
        'external_id',
        'sandbox'
    ];

    protected $hidden = ['pivot'];
}
