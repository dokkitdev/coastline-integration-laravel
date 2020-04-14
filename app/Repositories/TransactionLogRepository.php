<?php

namespace App\Repositories;

use App\Services\TransactionLogService;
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

    public function getWebhooksForHandle($action, $limit = 10)
    {
        return $this
            ->getQuery()
            ->where('handler', 'SimproWebhook')
            ->where('status', Response::HTTP_OK)
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_NEW)
            ->where('response->ID', $action)
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getBeforeLoggedJob($jobId)
    {
        return $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handler', 'GetJob')
            ->where('status', Response::HTTP_OK)
            ->orderBy('id', 'desc')
            ->first();
    }

    public function getForRetry($limit = 100)
    {
        return $this
            ->getQuery()
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_RETRY)
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();
    }

    public function retryTransactionExists($jobId)
    {
        return $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_RETRY)
            ->exists();
    }

    public function createdWebhookHandled($jobId)
    {
        return $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handler', 'SimproWebhook')
            ->where('handle_status', 'success')
            ->exists();
    }

    public function getLastModifiedJob($jobId, $date)
    {
        return $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handler', 'GetJob')
            ->where('status', Response::HTTP_OK)
            ->where('date', '<', $date)
            ->orderBy('date', 'desc')
            ->first();
    }

    public function updateOldHooks($date)
    {
        return $this
            ->getQuery()
            ->where('updated_at', '<', $date)
            ->where('handle_status', 'new')
            ->update([
                'handle_status' => 'error'
            ]);
    }

    public function deleteOld($date)
    {
        return $this
            ->getQuery()
            ->where('created_at', '<', $date)
            ->delete();
    }

    public function isNotDoubleSCPatch($jobId, $handler, $categoryExternalId)
    {
        $lastPatch = $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handler', $handler)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastPatch && $lastPatch['request']['CategoryExternalId'] === $categoryExternalId) {
            return false;
        }

        return true;
    }
}
