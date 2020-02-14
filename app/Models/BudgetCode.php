<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class BudgetCode extends Model
{
    use ModelTrait;

    protected $fillable = [
        'name',
        'work_stream',
        'external_id'
    ];

    protected $hidden = ['pivot'];
}
