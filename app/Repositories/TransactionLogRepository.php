<?php

namespace App\Repositories;

use Illuminate\Support\Arr;
use RonasIT\Support\Repositories\BaseRepository;
use App\Models\TransactionLog;

/**
 * @property TransactionLog $model
 */
class TransactionLogRepository extends BaseRepository
{
    public function __construct()
    {
        $this->setModel(TransactionLog::class);
    }

    public function search($filters)
    {
        return $this
            ->searchQuery($filters)
            ->with()
            ->getSearchResults();
    }
}
