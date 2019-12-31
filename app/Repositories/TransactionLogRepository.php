<?php

namespace App\Repositories;

use RonasIT\Support\Repositories\BaseRepository;
use App\Models\TransactionLog;
use Symfony\Component\HttpFoundation\Response;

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
            ->where('handler', $handler)
            ->where('status', Response::HTTP_OK)
            ->where('id', '<', $exceptionId)
            ->where('job_id', $jobId)
            ->orderBy('id', 'desc')
            ->first();
    }

    public function deleteOld($date)
    {
        return $this
            ->getQuery()
            ->where('created_at', '<', $date)
            ->delete();
    }
}
