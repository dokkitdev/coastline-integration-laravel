<?php

namespace App\Repositories;

use App\Services\TransactionLogService;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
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

    public function getUpdateNumberOfVisits()
    {
        return $this
            ->getQuery()
            ->where('handler', TransactionLogService::HANDLER_UPDATE_NUMBER_OF_VISITS)
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_NEW)
            ->orderBy('id', 'asc')
            ->get();
    }

    public function getForCp12Reparse($limit = 500)
    {
        return $this
            ->getQuery()
            ->where('cp12_job', TransactionLogService::CP12_JOB_REPARSE)
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getBeforeLoggedJob($jobId)
    {
        return $this
            ->getQuery()
            ->where('job_id', $jobId)
            ->where('handler', TransactionLogService::HANDLER_GET_JOB)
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

    public function getSiteAssetsForMOTUpdate($limit = 100)
    {
        return $this
            ->getQuery([
                'handler' => 'GetAsset',
                'status' => Response::HTTP_OK
            ])
            ->whereNull('handle_status')
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getLastJob($jobId)
    {
        return $this
            ->getQuery([
                'job_id' => $jobId,
                'handler' => TransactionLogService::HANDLER_GET_JOB,
                'status' => Response::HTTP_OK,
            ])
            ->orderBy('id', 'desc')
            ->first();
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
            ->where('handler', TransactionLogService::HANDLER_GET_JOB)
            ->where('status', Response::HTTP_OK)
            ->where('date', '<', $date)
            ->orderBy('date', 'desc')
            ->first();
    }

    public function countUpdateHooks()
    {
        return $this
            ->getQuery()
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_NEW)
            ->count();
    }

    public function getLastHook($limit = 200)
    {
        return $this
            ->getQuery()
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_NEW)
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    public function updateOldHooks($lastHookId)
    {
        return $this
            ->getQuery()
            ->where('id', '<', $lastHookId)
            ->where('handle_status', TransactionLogService::HANDLE_STATUS_NEW)
            ->update([
                'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
            ]);
    }

    public function deleteOld($date)
    {
        return $this
            ->getQuery()
            ->where('created_at', '<', $date)
            ->whereNotIn('id', function (Builder $query) use ($date) {
                $subQuery = DB::query()
                    ->select([
                        'id',
                        DB::raw("ROW_NUMBER() OVER (PARTITION BY job_id ORDER BY response->>'DateModified' DESC NULLS LAST, id DESC) as priority")
                    ])
                    ->from('transaction_logs')
                    ->where('created_at', '<', $date)
                    ->where('handler', TransactionLogService::HANDLER_GET_JOB);

                $query
                    ->select('id')
                    ->fromSub($subQuery, 'ids')
                    ->where(DB::raw('ids.priority'), 1);
            })
            ->delete();
    }

    public function isDoubleSCPatch($jobId, $handler, $categoryExternalId)
    {
        if (in_array($categoryExternalId, ['04 Work Completed', '07 Ready To Invoice'])) {
            $patches = $this
                ->getQuery()
                ->where('job_id', $jobId)
                ->where('handler', $handler)
                ->where('status', Response::HTTP_OK)
                ->get();

            if ($patches) {
                foreach ($patches as $patch) {
                    if ($patch['request']['CategoryExternalId'] === $categoryExternalId) {
                        return true;
                    }
                }
            }
        } else {
            $lastPatch = $this
                ->getQuery()
                ->where('job_id', $jobId)
                ->where('handler', $handler)
                ->where('status', Response::HTTP_OK)
                ->orderBy('id', 'desc')
                ->first();

            if ($lastPatch && $lastPatch['request']['CategoryExternalId'] === $categoryExternalId) {
                return true;
            }
        }

        return false;
    }
}
