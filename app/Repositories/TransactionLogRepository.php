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

    public function getBeforeLogged($handler, $simproWebhookId, $jobId, $companyId)
    {
        return $this
            ->getQuery()
            ->where('handler', '=', $handler)
            ->where('status', '=', 200)
            ->whereHas('simpro_webhook', function ($query) use ($simproWebhookId, $jobId, $companyId) {
                $query->where('id', '!=', $simproWebhookId);
                $query->where('job_id', '=', $jobId);
                $query->where('company_id', '=', $companyId);
            })
            ->orderBy('id', 'desc')
            ->first()->toArray();
    }
}
