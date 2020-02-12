<?php

namespace App\Services;

use App\ApiClients\ServiceConnectApiClient;
use App\ApiClients\SimproApiClient;
use App\Exceptions\BeforeLoggedJobDoesntExistException;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property ServiceConnectApiClient $serviceConnectApiClient
 * @property TransactionLogService $transactionLogService
 * @property SimproApiClient $apiClient
 */
class SimproService extends EntityService
{
    const NO_ACCESS_TAGS = [54, 55, 56];

    protected $apiClient;
    protected $serviceConnectApiClient;
    protected $transactionLogService;

    public function __construct()
    {
        $this->serviceConnectApiClient = app(ServiceConnectApiClient::class);
        $this->transactionLogService = app(TransactionLogService::class);
        $this->apiClient = app(SimproApiClient::class);
    }

    public function requestVerification($header, $body)
    {
        return hash_equals($header, hash_hmac('sha1', $body, config('app.simpro_webhook_secret')));
    }

    public function saveWebhook($data)
    {
        $this->transactionLogService->create([
            'job_id' => Arr::get($data, 'reference.jobID'),
            'response' => $data,
            'status' => Response::HTTP_OK,
            'handler' => 'SimproWebhook',
            'handle_status' => TransactionLogService::HANDLE_STATUS_NEW
        ]);
    }

    public function doCP12Job($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        if (!$this->isCP12Job($job)) {
            return false;
        }

        $siteId = $job['Site']['ID'];

        $assetTypeId = config('app.simpro_asset_type_id');
        $assetType = $this->apiClient->getAssetType($companyId, $jobId, $siteId, $assetTypeId);

        $assetId = $assetType[0]['ID'];

        $asset = $this->apiClient->getAsset($companyId, $jobId, $siteId, $assetId);

        $lastServiceDate = $asset['CustomFields'][0]['Value'];

        $lastTestDate = $asset['LastTest']['Date'];

        $serviceLevels = $this->apiClient->getAssetServiceLevels($companyId, $jobId, $siteId, $assetId);
        $serviceLevelId = $serviceLevels[0]['ServiceLevel']['ID'];

        $serviceDate = $this->getServiceDate($lastTestDate, $lastServiceDate, $serviceLevelId);

        $customField = $this->filterCP12CustomField($job['CustomFields']);
        $customFieldId = $customField['CustomField']['ID'];
        $nowDate = Carbon::now()->format('Y-m-d');

        if (config('app.cp12_job_do') === true) {
            $this->apiClient->patchAssetServiceLevels($companyId, $jobId, $siteId, $assetId, $serviceLevelId, $serviceDate);
            $this->apiClient->patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $nowDate);
        } else {
            $this->transactionLogService->repository->update($data['id'], [
                'cp12_job_result' => [
                    'last_test_date' => $lastTestDate,
                    'last_service_date' => $lastServiceDate,
                    'service_level_id' => $serviceLevelId,
                    'service_date' => $serviceDate->format('Y-m-d')
                ]
            ]);
        }

        return true;
    }

    public function checkJobsCustomer($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        if ($data['response']['ID'] === 'job.deleted') {
            $beforeLogged = $this->transactionLogService->repository->getBeforeLoggedJob($jobId);

            if (!$beforeLogged) {
                throw new BeforeLoggedJobDoesntExistException();
            }

            $job = $beforeLogged['response'];
        } else {
            $job = $this->apiClient->getJob($companyId, $jobId);
        }

        $customerId = $job['Customer']['ID'];

        return $customerId == config('app.simpro_customer_id');
    }

    public function webhookHandler($data)
    {
        $this->apiClient->refreshToken();
        $this->serviceConnectApiClient->refreshToken();

        switch ($data['response']['ID']) {
            case 'job.created':
                $this->jobCreated($data);
                break;
            case 'job.updated':
                $this->jobUpdated($data);
                break;
            case 'job.deleted':
                $this->jobDeleted($data);
                break;
            case 'job.schedule.created':
                $this->scheduleCreated($data);
                break;
        }
    }

    protected function scheduleCreated($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];
        $job = $this->apiClient->getJob($companyId, $jobId);
        $siteId = $job['Site']['ID'];
        $site = $this->apiClient->getSite($companyId, $siteId, $jobId);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => '02 Appointment made',
            'Comments' => '02 Appointment made'
        ];

        $this->serviceConnectApiClient->bookSubcontractorOrderPatch($data, $jobId);
    }

    protected function jobDeleted($data)
    {
        $jobId = $data['job_id'];

        $beforeLogged = $this->transactionLogService->repository->getBeforeLoggedJob($jobId);

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        $siteId = $beforeLoggedJob['Site']['ID'];
        $companyId = $data['response']['reference']['companyID'];
        $site = $this->apiClient->getSite($companyId, $siteId, $jobId);

        $customField = $this->filterSubcontractOrderIdCustomField($beforeLoggedJob['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $beforeLoggedJob['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => '06 Cancel Order',
            'Comments' => '06 Cancel Order'
        ];

        $this->serviceConnectApiClient->bookSubcontractorOrderPatch($data, $jobId);
    }

    protected function jobUpdated($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        $date = Carbon::createFromFormat('Y-m-d\TH:i:s+', Arr::get($job, 'DateModified'))
            ->format('Y-m-d H:i:s');

        $beforeLogged = $this->transactionLogService->repository->getLastModifiedJob($data['job_id'], $date);

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        $siteId = $job['Site']['ID'];
        $site = $this->apiClient->getSite($companyId, $siteId, $jobId);

        if (($job['Stage'] != 'Archived') && ($job['Stage'] != $beforeLoggedJob['Stage'])) {
            $this->stageChanged($job, $site, $jobId);
        }

        if ($job['Tags'] != $beforeLoggedJob['Tags']) {
            $this->tagsChanged($job, $beforeLoggedJob, $site, $jobId);
        }
    }

    protected function stageChanged($job, $site, $jobId)
    {
        $categoryExternalId = $this->getCategoryExternalId($job['Stage']);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => $categoryExternalId,
            'Comments' => $categoryExternalId
        ];

        $this->serviceConnectApiClient->bookSubcontractorOrderPatch($data, $jobId);
    }

    protected function tagsChanged($job, $beforeLoggedJob, $site, $jobId)
    {
        $tags = $job['Tags'];
        $beforeLoggedTagIDs = Arr::pluck($beforeLoggedJob['Tags'], 'ID');

        $filteredTags = collect($tags)
            ->whereNotIn('ID', $beforeLoggedTagIDs)
            ->whereIn('ID', self::NO_ACCESS_TAGS);

        if ($filteredTags->isNotEmpty()) {
            $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

            $data = [
                'PrimaryOrderNumber' => $job['OrderNo'],
                'SubcontractOrderId' => $customField['Value'],
                'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
                'CategoryExternalId' => '03 No access',
                'Comments' => '03 No access'
            ];

            $this->serviceConnectApiClient->bookSubcontractorOrderPatch($data, $jobId);
        }
    }

    protected function jobCreated($data)
    {
        $companyId = $data['response']['reference']['companyID'];
        $jobId = $data['response']['reference']['jobID'];

        $job = $this->apiClient->getJob($companyId, $jobId);

        if (empty($job['OrderNo'])) {
            $this->requiringAuthorizationJobWorkflow($jobId, $companyId, $job);
        } else {
            $this->authorizedJobWorkflow($jobId, $companyId, $job);
        }
    }

    protected function requiringAuthorizationJobWorkflow($jobId, $companyId, $job)
    {
        $siteId = $job['Site']['ID'];

        $site = $this->apiClient->getSite($companyId, $siteId, $jobId);

        $salesOrder = $this->serviceConnectApiClient->salesOrderPost($job, $site, $jobId);

        $this->apiClient->patchJob($companyId, $jobId, $salesOrder);

        $bookSubContractorOrderResponse = $this->serviceConnectApiClient->bookSubcontractorOrderPost($salesOrder['PrimaryOrderNumber'], $jobId);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);
        $this->apiClient->patchJobCustomField($companyId, $jobId, $customField, $bookSubContractorOrderResponse);

        $bookSubContractorOrderResponse['CategoryExternalId'] = '01 Order acknowledgement';
        $bookSubContractorOrderResponse['Comments'] = '01 Order acknowledgement';
        $this->serviceConnectApiClient->bookSubcontractorOrderPatch($bookSubContractorOrderResponse, $jobId);
    }

    protected function authorizedJobWorkflow($jobId, $companyId, $job)
    {
        $this->serviceConnectApiClient->salesOrderPatch($job, $jobId);

        $bookSubContractorOrderResponse = $this->serviceConnectApiClient->bookSubcontractorOrderPost($job['OrderNo'], $jobId);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);
        $this->apiClient->patchJobCustomField($companyId, $jobId, $customField, $bookSubContractorOrderResponse);
    }

    protected function filterSubcontractOrderIdCustomField($jobCustomFields)
    {
        return collect($jobCustomFields)->first(function ($value) {
            return $value['CustomField']['Name'] === 'SubcontractOrderID';
        });
    }

    protected function isCP12Job($job)
    {
        $customField = $this->filterCP12CustomField($job['CustomFields']);
        $customFieldValue = $customField['Value'];
        $costCenter = $this->filterCP12CostCenter($job['Sections']);

        return ($job['Stage'] === 'Complete' & $job['Type'] === 'Service' && !empty($costCenter) && !empty($customField) && empty($customFieldValue));
    }

    protected function filterCP12CostCenter($jobSections)
    {
        return collect($jobSections)->first(function ($value) {
            return $value['CostCenters'][0]['CostCenter']['ID'] === 56;
        });
    }

    protected function filterCP12CustomField($jobCustomFields)
    {
        return collect($jobCustomFields)->first(function ($value) {
            return $value['CustomField']['Name'] === 'CP12';
        });
    }

    protected function getCategoryExternalId($stage)
    {
        switch (trim($stage)) {
            case 'Pending':
                return '01 Order acknowledgement';
            case 'Progress':
                return '02 Appointment made';
            case 'Complete':
                return '04 Work completed';
        }
    }

    protected function getServiceLevelMonths($serviceLevelId)
    {
        if (config('app.env') === 'production') {
            switch ($serviceLevelId) {
                case 15:
                    return 10;
                case 3:
                case 51:
                    return 12;
                case 1:
                    return 3;
                case 2:
                    return 6;
            }
        } else {
            switch ($serviceLevelId) {
                case 74:
                    return 10;
                case 75:
                case 76:
                    return 12;
                case 77:
                    return 3;
                case 78:
                    return 6;
            }
        }
    }

    protected function getServiceDate($lastTestDate, $lastServiceDate, $serviceLevelId)
    {
        $lastTestDateCarbon = Carbon::createFromFormat('Y-m-d', $lastTestDate);
        $lastServiceDateCarbon = Carbon::createFromFormat('Y-m-d', $lastServiceDate);

        $lastServiceDatePlus10Months = Carbon::createFromFormat('Y-m-d', $lastServiceDate)->addMonths(10);
        $lastServiceDatePlus12Months = Carbon::createFromFormat('Y-m-d', $lastServiceDate)->addMonths(12);

        if ($lastTestDateCarbon->gt($lastServiceDatePlus10Months) && $lastTestDateCarbon->lt($lastServiceDatePlus12Months)) {
            $serviceDate = $lastServiceDateCarbon->addMonths(2 * $this->getServiceLevelMonths($serviceLevelId));
        } else {
            $serviceDate = $lastTestDateCarbon->addMonths($this->getServiceLevelMonths($serviceLevelId));
        }

        return $serviceDate;
    }
}
