<?php

namespace App\Repositories;

use App\Models\UpdateLog;
use RonasIT\Support\Repositories\BaseRepository;

/**
 * @property UpdateLog $model
 */
class UpdateLogRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(UpdateLog::class);
    }
}
