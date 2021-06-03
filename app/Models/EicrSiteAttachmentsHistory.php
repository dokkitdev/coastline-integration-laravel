<?php

namespace App\Models;

use RonasIT\Support\Traits\ModelTrait;
use Illuminate\Database\Eloquent\Model;

class EicrSiteAttachmentsHistory extends Model
{
    use ModelTrait;

    protected $fillable = [
        'sites_pulled_at',
        'sites_count',
    ];

    protected $hidden = ['pivot'];
}
