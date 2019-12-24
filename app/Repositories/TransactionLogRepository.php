<?php

namespace App\Repositories;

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

    public function getBeforeLogged($handler, $exceptionId, $jobId)
    {
        return $this
            ->getQuery()
            ->where('handler', '=', $handler)
            ->where('status', '=', 200)
            ->where('id', '<', $exceptionId)
            ->where('job_id', '=', $jobId)
            ->orderBy('id', 'desc')
            ->first();
    }
}
