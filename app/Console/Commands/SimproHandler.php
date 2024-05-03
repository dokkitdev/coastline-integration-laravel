<?php

namespace App\Console\Commands;

use App\ApiClients\ServiceConnectApiClient;
use App\ApiClients\SimproApiClient;
use App\Exceptions\ApiCallException;
use App\Exceptions\UnknownCodeExternalIdException;
use App\Services\EicrSiteAttachmentsHistoryService;
use App\Services\SimproService;
use App\Services\TransactionLogService;
use App\Services\UpdateLogService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Exception;
use Illuminate\Support\Arr;
use PHPUnit\Framework\ExpectationFailedException;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property TransactionLogService $transactionLogService
 * @property SimproService $simproService
 * @property SimproApiClient $simproApiClient
 * @property ServiceConnectApiClient $serviceConnectApiClient
 * @property EicrSiteAttachmentsHistoryService $eicrSiteAttachmentsHistoryService
 */
class SimproHandler extends Command
{
    protected $signature = 'simpro:handle';

    protected $description = 'Simpro handler';

    protected $simproService;
    protected $simproApiClient;
    protected $transactionLogService;
    protected $serviceConnectApiClient;
    protected $eicrSiteAttachmentsHistoryService;

    protected $companyId;
    protected $jobCustomFieldIdNumberOfVisits;

    public function handle()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->simproService = app(SimproService::class);
        $this->simproApiClient = app(SimproApiClient::class);
        $this->serviceConnectApiClient = app(ServiceConnectApiClient::class);
        $this->eicrSiteAttachmentsHistoryService = app(EicrSiteAttachmentsHistoryService::class);

        $this->companyId = (int) config('app.simpro_company_id');
        $this->jobCustomFieldIdNumberOfVisits = (int) config('app.simpro_job_number_of_visits_custom_field_id');

        $this->eicrSiteAttachmentsHistoryService->eicrSiteAttachments();

        $this->updateNumberOfVisits();

        $this->updateMOT();

        $this->cp12Reparse();

        $this->updateLogHandle();

        $this->retry();

        $this->processing('job.created', 'response.reference.jobID');

        $this->processing('job.updated', 'id');

        $this->processing('job.status', 'id');

        $this->processing('job.stage.invoiced', 'id');

        $this->processing('job.deleted', 'response.reference.jobID');

        $this->processing('job.schedule.created', 'response.reference.scheduleID');

        return true;
    }

    protected function updateNumberOfVisits()
    {
        $transactionLogs = $this->transactionLogService->getUpdateNumberOfVisits();

        foreach ($transactionLogs as $transactionLog) {
            try {
                $this->simproApiClient->refreshToken();
                $schedulesNumber = $this->simproApiClient->countJobSchedules($this->companyId, $transactionLog['job_id']);

                $this->simproApiClient->patchJobCustomFieldValue(
                    $this->companyId,
                    $transactionLog['job_id'],
                    $this->jobCustomFieldIdNumberOfVisits,
                    $schedulesNumber,
                    false
                );

                $this->transactionLogService->update($transactionLog->id, [
                    'handle_status' => TransactionLogService::HANDLE_STATUS_SUCCESS,
                ]);
            } catch (Exception $e) {
                report($e);

                $this->transactionLogService->update($transactionLog->id, [
                    'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR,
                ]);
            }
        }
    }

    protected function updateLogHandle()
    {
        $service = app(UpdateLogService::class);

        $service->handleCP12AttachmentsJobs();

        $service->handleEICRCRONJobSites();
    }

    protected function cp12Reparse()
    {
        if (config('app.cp12_job_reparse') === false) {
            return true;
        }

        $webhooks = $this->transactionLogService->getForCp12Reparse();

        $webhooks->each(function ($transactionLog) {
            try {
                $result = $this->simproService->doCP12Job($transactionLog);

                $transactionStatus = ($result) ? TransactionLogService::CP12_JOB_SUCCESS : TransactionLogService::CP12_JOB_FALSE;

                $this->transactionLogService->update($transactionLog->id, [
                    'cp12_job' => $transactionStatus
                ]);
            } catch (Exception $e) {
                report($e);
                $this->transactionLogService->update($transactionLog->id, [
                    'cp12_job' => TransactionLogService::CP12_JOB_ERROR,
                    'cp12_job_result' => ['error' => $e->getMessage()]
                ]);
            }
        });

        return true;
    }

    protected function processing($action, $sortBy)
    {
        $limit = config('app.count_webhooks_handle');

        $webhooks = $this->transactionLogService->getWebhooksForHandle($action, $limit);

        $webhooks->sortBy($sortBy)
            ->each(function ($transactionLog) use ($action) {
                try {
                    if (
                        (($action === 'job.status') || ($action === 'job.stage.invoiced')) &&
                        empty($transactionLog['cp12_job'])
                    ) {
                        $result = $this->simproService->doCP12Job($transactionLog);

                        $transactionStatus = ($result) ? TransactionLogService::CP12_JOB_SUCCESS : TransactionLogService::CP12_JOB_FALSE;

                        $this->transactionLogService->update($transactionLog->id, [
                            'cp12_job' => $transactionStatus
                        ]);
                    }
                } catch (Exception $e) {
                    if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                        throw $e;
                    }
                    report($e);
                    $this->transactionLogService->update($transactionLog->id, [
                        'cp12_job' => TransactionLogService::CP12_JOB_ERROR,
                        'cp12_job_result' => ['error' => $e->getMessage()]
                    ]);
                }

                if (config('app.simpro_job_do') === true) {
                    try {
                        if (!$this->transactionLogService->retryTransactionExists($transactionLog['job_id'])) {
                            if ($this->simproService->checkJobsCustomer($transactionLog)) {
                                $this->simproService->webhookHandler($transactionLog);

                                $transactionStatus = TransactionLogService::HANDLE_STATUS_SUCCESS;
                            } else {
                                $transactionStatus = TransactionLogService::HANDLE_STATUS_WRONG_CUSTOMER;
                            }

                            $this->transactionLogService->update($transactionLog->id, [
                                'handle_status' => $transactionStatus
                            ]);
                        }

                    } catch (UnknownCodeExternalIdException $e) {
                        $this->transactionLogService->update($transactionLog->id, [
                            'handle_status' => TransactionLogService::HANDLE_STATUS_UNKNOWN_CODE_EXTERNAL_ID
                        ]);
                    } catch (Exception $e) {
                        if (($e instanceof ApiCallException) && ($transactionLog['response']['ID'] === SimproService::WEBHOOK_TYPE_JOB_CREATED)) {
                            throw $e;
                        }

                        if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                            throw $e;
                        }

                        report($e);
                        $this->transactionLogService->update($transactionLog->id, [
                            'handle_status' => TransactionLogService::HANDLE_STATUS_ERROR
                        ]);
                    }
                } else {
                    $this->transactionLogService->update($transactionLog->id, [
                        'handle_status' => TransactionLogService::HANDLE_STATUS_TURNED_OFF
                    ]);
                }
            });
    }

    public function retry()
    {
        $transactionLogs = $this->transactionLogService->getForRetry();

        $transactionLogs->each(function ($transactionLog) {
            try {
                $companyId = $this->companyId;
                $jobId = $transactionLog['job_id'];

                if ($transactionLog['handler'] === 'PatchJob') {
                    if (Arr::has($transactionLog, 'request.OrderNo')) {
                        $patchJobResult = $this->simproApiClient->patchJob($companyId, $jobId, [
                            'OrderNo' => $transactionLog['request']['OrderNo'],
                        ]);

                        if (empty($patchJobResult)) {
                            $log = $this->transactionLogService->first([
                                'job_id' => $jobId,
                                'handler' => 'BookSubcontractorOrderPost',
                                'status' => Response::HTTP_OK
                            ]);

                            $value = Arr::get($log, 'response.SubcontractOrderId');
                            if ($value) {
                                $this->simproApiClient->patchJobCustomFieldValue($companyId, $jobId, 10, $value);
                            }
                        }
                    } else {
                        $this->simproApiClient->patchJob($companyId, $jobId, [
                            'Tags' => $transactionLog['request']['Tags'],
                        ]);
                    }
                }

                if (($transactionLog['handler'] === 'PatchJobCustomField_9') || ($transactionLog['handler'] === 'PatchJobCustomField_10')) {
                    $exploded = explode('_', $transactionLog['handler']);
                    $customFieldId = $exploded[1];
                    $value = $transactionLog['request']['Value'];
                    $this->simproApiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value);
                }

                if ($transactionLog['handler'] === 'SalesOrderPatch') {
                    $data = $transactionLog['request'];

                    $this->serviceConnectApiClient->salesOrderPatch($data, $jobId);
                }

                $this->transactionLogService->update($transactionLog->id, [
                    'handle_status' => TransactionLogService::HANDLE_STATUS_RETRIED,
                ]);
            } catch (Exception $e) {
                if ((app()->environment() === 'testing') && ($e instanceof ExpectationFailedException)) {
                    throw $e;
                }
                report($e);
            }
        });
    }

    public function updateMOT()
    {
        if (!config('app.do_mot_update')) {
            return true;
        }

        $this->simproApiClient->refreshToken();

        $transactionLogs = $this->transactionLogService->getSiteAssetsForMOTUpdate();

        $transactionLogs->each(function ($assetTransactionLog) {
            try {
                $companyId = $this->companyId;
                $jobId = $assetTransactionLog['job_id'];

                $assetPreceedCustomFieldId = config('app.simpro_asset_preceed_custom_field_id');
                $assetMOTCustomFieldId = config('app.simpro_asset_mot_custom_field_id');

                $siteAsset = $assetTransactionLog['response'];
                $precedingServiceDate = $this->getCustomFieldValue(Arr::get($siteAsset, 'CustomFields', []), $assetPreceedCustomFieldId);
                $MOTServiceDate = $this->getCustomFieldValue(Arr::get($siteAsset, 'CustomFields', []), $assetMOTCustomFieldId);

                if (!empty($precedingServiceDate) && empty($MOTServiceDate)) {
                    $jobTransactionLog = $this->transactionLogService->getLastJob($jobId);
                    $job = $jobTransactionLog['response'];

                    $assetServiceLevels = $this->simproApiClient->getAssetServiceLevels($companyId, $jobId, $job['Site']['ID'], $siteAsset['ID']);
                    $serviceDate = Arr::get($assetServiceLevels, '0.ServiceDate');

                    if ($serviceDate) {
                        $lastYearsMOTDateString = Carbon::createFromFormat('Y-m-d', $serviceDate)->subYear()->format('Y-m-d');

                        $this->simproApiClient->patchAssetCustomFieldValue($companyId, $jobId, $job['Site']['ID'], $siteAsset['ID'], $assetMOTCustomFieldId, $lastYearsMOTDateString);
                    }
                }

                $this->transactionLogService->update($assetTransactionLog['id'], [
                    'handle_status' => 'mot_update_success'
                ]);
            } catch (Exception $e) {
                $this->transactionLogService->update($assetTransactionLog['id'], [
                    'handle_status' => 'mot_update_error'
                ]);

                report($e);
            }
        });

        return true;
    }

    protected function getCustomFieldValue($customFields, $customFieldId)
    {
        $customField = collect($customFields)->first(function ($value) use ($customFieldId) {
            return $value['CustomField']['ID'] === $customFieldId;
        }, []);

        return Arr::get($customField, 'Value');
    }
}
