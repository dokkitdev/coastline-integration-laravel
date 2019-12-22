<?php

namespace App\Services;

use App\Repositories\SimproWebhookRepository;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use function GuzzleHttp\json_decode;
use Exception;

/**
 * @property SimproWebhookRepository $repository
 * @property Client $guzzle
 * @property ServiceConnectService $serviceConnectService
 * @property TransactionLogService $transactionLogService
 */
class SimproWebhookService extends EntityService
{
    protected $guzzle;
    protected $serviceConnectService;
    protected $transactionLogService;
    protected $entity;

    public function __construct()
    {
        $this->setRepository(SimproWebhookRepository::class);
        $this->guzzle = app(Client::class);
        $this->serviceConnectService = app(ServiceConnectService::class);
        $this->transactionLogService = app(TransactionLogService::class);
    }

    public function requestVerification($header, $body, $secret)
    {
        return hash_equals($header, hash_hmac('sha1', $body, $secret));
    }

    public function webhookHandler($data)
    {
        $this->entity = $this->create([
            'action' => $data['ID'],
            'test_id' => Arr::get($data, 'reference.testID'),
            'company_id' => Arr::get($data, 'reference.companyID'),
            'job_id' => Arr::get($data, 'reference.jobID'),
            'status' => 'processing'
        ]);

        switch ($data['ID']) {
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

        $this->update($this->entity['id'], [
            'status' => 'completed'
        ]);
    }

    protected function scheduleCreated($data)
    {
        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];
        $job = $this->getJobRequest($companyId, $jobId);
        $siteId = $job['Site']['ID'];
        $site = $this->getSiteRequest($companyId, $siteId);

        $customField = $this->filterSubcontractOrderIDCustomField($job['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => '02 Appointment made',
            'Comments' => '02 Appointment made'
        ];

        $this->serviceConnectService->bookSubcontractorOrderPatchRequest($data);

        return true;
    }

    protected function jobDeleted($data)
    {
        $companyId = $data['reference']['companyID'];

        $beforeLogged = $this->transactionLogService->repository->getBeforeLogged(
            'GetJob',
            $this->entity['id'],
            $this->entity['job_id'],
            $this->entity['company_id']
        );

        $beforeLoggedJob = $beforeLogged['response'];

        $siteId = $beforeLoggedJob['Site']['ID'];
        $site = $this->getSiteRequest($companyId, $siteId);

        $customField = $this->filterSubcontractOrderIDCustomField($beforeLoggedJob['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $beforeLoggedJob['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => '06 Cancel Order',
            'Comments' => '06 Cancel Order'
        ];

        $this->serviceConnectService->bookSubcontractorOrderPatchRequest($data);

        return true;
    }

    protected function jobUpdated($data)
    {
        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];
        $job = $this->getJobRequest($companyId, $jobId);
        $siteId = $job['Site']['ID'];
        $site = $this->getSiteRequest($companyId, $siteId);

        $beforeLogged = $this->transactionLogService->repository->getBeforeLogged(
            'GetJob',
            $this->entity['id'],
            $this->entity['job_id'],
            $this->entity['company_id']
        );

        $beforeLoggedJob = $beforeLogged['response'];

        if ($job['Stage'] != 'Archived' && $job['Stage'] != $beforeLoggedJob['Stage']) {
            $this->stageChanged($job, $site);
        }

        if ($job['Tags'] != $beforeLoggedJob['Tags']) {
            $this->tagsChanged($job, $beforeLoggedJob, $site);
        }

        return true;
    }

    protected function stageChanged($job, $site)
    {
        $categoryExternalId = $this->getCategoryExternalId($job['Stage']);

        $customField = $this->filterSubcontractOrderIDCustomField($job['CustomFields']);

        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'SubcontractOrderId' => $customField['Value'],
            'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
            'CategoryExternalId' => $categoryExternalId,
            'Comments' => $categoryExternalId
        ];

        $this->serviceConnectService->bookSubcontractorOrderPatchRequest($data);

        return true;
    }

    protected function tagsChanged($job, $beforeLoggedJob, $site)
    {
        $tags = $job['Tags'];
        $beforeLoggedTagIDs = collect($beforeLoggedJob['Tags'])->map(function ($item) {
            return $item['ID'];
        });

        $filteredTags = collect($tags)
            ->whereNotIn('ID', $beforeLoggedTagIDs)
            ->whereIn('ID', [54, 55, 56]);

        if ($filteredTags->isNotEmpty()) {
            $customField = $this->filterSubcontractOrderIDCustomField($job['CustomFields']);

            $data = [
                'PrimaryOrderNumber' => $job['OrderNo'],
                'SubcontractOrderId' => $customField['Value'],
                'CustomerExternalId' => Arr::get($site, 'CustomFields.0.Value'),
                'CategoryExternalId' => '03 No access',
                'Comments' => '03 No access'
            ];

            $this->serviceConnectService->bookSubcontractorOrderPatchRequest($data);
        }

        return true;
    }

    protected function jobCreated($data)
    {
        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];

        $job = $this->getJobRequest($companyId, $jobId);

        if (empty($job['OrderNo'])) {
            $siteId = $job['Site']['ID'];

            $site = $this->getSiteRequest($companyId, $siteId);

            $salesOrder = $this->serviceConnectService->salesOrderPostRequest($job, $site);

            $this->patchJobRequest($companyId, $jobId, $salesOrder);

            $bookSubContractorOrderResponse = $this->serviceConnectService
                ->bookSubcontractorOrderPostRequest($salesOrder['PrimaryOrderNumber']);

            $this->patchJobCustomFieldRequest($companyId, $jobId, $job['CustomFields'], $bookSubContractorOrderResponse);

            $bookSubContractorOrderResponse['CategoryExternalId'] = '01 Order acknowledgement';
            $bookSubContractorOrderResponse['Comments'] = '01 Order acknowledgement';
            $this->serviceConnectService
                ->bookSubcontractorOrderPatchRequest($bookSubContractorOrderResponse);
        } else {
            $this->serviceConnectService->salesOrderPatchRequest($job);

            $bookSubContractorOrderResponse = $this->serviceConnectService
                ->bookSubcontractorOrderPostRequest($job['OrderNo']);

            $this->patchJobCustomFieldRequest($companyId, $jobId, $job['CustomFields'], $bookSubContractorOrderResponse);
        }

        return true;
    }

    protected function getJobRequest($companyId, $jobId)
    {
        $action = 'companies/'.$companyId.'/jobs/'.$jobId;
        $query = [
            'display' => 'all'
        ];

        return $this->request('get', $action, 'GetJob', null, $query);
    }

    protected function patchJobRequest($companyId, $jobId, $salesOrder)
    {
        $action = 'companies/'.$companyId.'/jobs/'.$jobId;
        $data = [
            'OrderNo' => $salesOrder['PrimaryOrderNumber']
        ];

        return $this->request('patch', $action, 'PatchJob', $data);
    }

    protected function patchJobCustomFieldRequest($companyId, $jobId, $jobCustomFields, $bookSubContractorOrderResponse)
    {
        $customField = $this->filterSubcontractOrderIDCustomField($jobCustomFields);

        $action = 'companies/'.$companyId.'/jobs/'.$jobId.'/customFields/'.$customField['CustomField']['ID'];
        $data = [
            'Value' => (string) $bookSubContractorOrderResponse['SubcontractOrderId']
        ];

        return $this->request('patch', $action, 'PatchJobCustomField', $data);
    }

    protected function getSiteRequest($companyId, $siteId)
    {
        $action = 'companies/'.$companyId.'/sites/'.$siteId;

        return $this->request('get', $action, 'GetSite');
    }

    protected function request($method, $action, $loggedHandlerName, $data = null, $query = null)
    {
        $url = env('SIMPRO_API_URL') . 'api/v1.0/' . $action;

        $response = $this->guzzle->request($method, $url, [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->getToken(),
            ],
            RequestOptions::QUERY => $query,
            RequestOptions::JSON => $data
        ]);

        $content = $response->getBody()->getContents();

        $decodedContent = $content ? json_decode($content, true) : $content;

        $this->transactionLogService->create([
            'simpro_webhook_id' => $this->entity['id'],
            'status' => $response->getStatusCode(),
            'date' => $response->getHeaderLine('Date'),
            'request' => $data,
            'response' => $decodedContent,
            'handler' => $loggedHandlerName
        ]);

        return $decodedContent;
    }

    protected function refreshToken()
    {
        $this->token = null;

        $this->getToken();
    }

    protected function getToken()
    {
        if (!empty($this->token)) {
            return $this->token;
        }

        $url = env('SIMPRO_API_URL') . 'oauth2/token';

        $response = $this->guzzle->post($url, [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json'
            ],
            RequestOptions::JSON => [
                'grant_type' => env('SIMPRO_GRANT_TYPE'),
                'client_id' => env('SIMPRO_CLIENT_ID'),
                'client_secret' => env('SIMPRO_CLIENT_SECRET')
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        $this->token = $data['access_token'];

        return $data['access_token'];
    }

    protected function filterSubcontractOrderIDCustomField($jobCustomFields)
    {
        return collect($jobCustomFields)->first(function ($value) {
            return $value['CustomField']['Name'] === 'SubcontractOrderID';
        });
    }

    protected function getCategoryExternalId($stage)
    {
        switch (trim($stage)) {
            case 'Pending':
                $categoryExternalId = '01 Order acknowledgement';
                break;
            case 'Progress':
                $categoryExternalId = '02 Appointment made';
                break;
            case 'Complete':
                $categoryExternalId = '04 Work completed';
                break;
        }

        return $categoryExternalId;
    }
}
