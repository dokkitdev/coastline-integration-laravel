<?php

namespace App\Services;

use App\Exceptions\BadResponseException;
use App\Exceptions\BeforeLoggedJobDoesntExistException;
use Illuminate\Support\Arr;
use RonasIT\Support\Services\EntityService;
use GuzzleHttp\RequestOptions;
use RonasIT\Support\Services\HttpRequestService;
use function GuzzleHttp\json_decode;

/**
 * @property ServiceConnectService $serviceConnectService
 * @property TransactionLogService $transactionLogService
 * @property HttpRequestService $httpRequestService
 */
class SimproService extends EntityService
{
    const TAG_NO_ACCESS_1 = 54;
    const TAG_NO_ACCESS_2 = 55;
    const TAG_NO_ACCESS_3 = 56;

    protected $serviceConnectService;
    protected $transactionLogService;
    protected $httpRequestService;
    protected $entity;
    protected $token = null;

    public function __construct()
    {
        $this->serviceConnectService = app(ServiceConnectService::class);
        $this->transactionLogService = app(TransactionLogService::class);
        $this->httpRequestService = app(HttpRequestService::class);
        $this->httpRequestService->set(RequestOptions::HTTP_ERRORS, false);
    }

    public function requestVerification($header, $body, $secret)
    {
        return hash_equals($header, hash_hmac('sha1', $body, $secret));
    }

    public function webhookHandler($data)
    {
        $this->entity = $this->transactionLogService->create([
            'job_id' => Arr::get($data, 'reference.jobID'),
            'response' => $data,
            'status' => 200,
            'handler' => 'SimproWebhook'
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
    }

    protected function scheduleCreated($data)
    {
        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];
        $job = $this->getJobRequest($companyId, $jobId);
        $siteId = $job['Site']['ID'];
        $site = $this->getSiteRequest($companyId, $siteId);

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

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
        $beforeLogged = $this->transactionLogService->repository->getBeforeLogged(
            'GetJob',
            $this->entity['id'],
            $this->entity['job_id']
        );

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        $siteId = $beforeLoggedJob['Site']['ID'];
        $companyId = $data['reference']['companyID'];
        $site = $this->getSiteRequest($companyId, $siteId);

        $customField = $this->filterSubcontractOrderIdCustomField($beforeLoggedJob['CustomFields']);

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
        $beforeLogged = $this->transactionLogService->repository->getBeforeLogged(
            'GetJob',
            $this->entity['id'],
            $this->entity['job_id']
        );

        if (!$beforeLogged) {
            throw new BeforeLoggedJobDoesntExistException();
        }

        $beforeLoggedJob = $beforeLogged['response'];

        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];
        $job = $this->getJobRequest($companyId, $jobId);
        $siteId = $job['Site']['ID'];
        $site = $this->getSiteRequest($companyId, $siteId);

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

        $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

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
        $beforeLoggedTagIDs = Arr::pluck($beforeLoggedJob['Tags'], 'ID');

        $filteredTags = collect($tags)
            ->whereNotIn('ID', $beforeLoggedTagIDs)
            ->whereIn('ID', [self::TAG_NO_ACCESS_1, self::TAG_NO_ACCESS_2, self::TAG_NO_ACCESS_3]);

        if ($filteredTags->isNotEmpty()) {
            $customField = $this->filterSubcontractOrderIdCustomField($job['CustomFields']);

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
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");
        $query = [
            'display' => 'all'
        ];

        return $this->makeRequest('get', 'GetJob', $query, $url);
    }

    protected function patchJobRequest($companyId, $jobId, $salesOrder)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");
        $data = [
            'OrderNo' => $salesOrder['PrimaryOrderNumber']
        ];

        return $this->makeRequest('patch', 'PatchJob', $data, $url);
    }

    protected function patchJobCustomFieldRequest($companyId, $jobId, $jobCustomFields, $bookSubContractorOrderResponse)
    {
        $customField = $this->filterSubcontractOrderIdCustomField($jobCustomFields);

        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/customFields/{$customField['CustomField']['ID']}");
        $data = [
            'Value' => (string) $bookSubContractorOrderResponse['SubcontractOrderId']
        ];

        return $this->makeRequest('patch', 'PatchJobCustomField', $data, $url);
    }

    protected function getSiteRequest($companyId, $siteId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}");

        return $this->makeRequest('get', 'GetSite', null, $url);
    }

    protected function getToken()
    {
        if (!empty($this->token)) {
            return $this->token;
        }

        $url = env('SIMPRO_API_URL') . 'oauth2/token';;
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        ];
        $data = [
            'grant_type' => env('SIMPRO_GRANT_TYPE'),
            'client_id' => env('SIMPRO_CLIENT_ID'),
            'client_secret' => env('SIMPRO_CLIENT_SECRET')
        ];

        $response = $this->makeRequest('post', 'GetSimproToken', $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    protected function filterSubcontractOrderIdCustomField($jobCustomFields)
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

    protected function makeRequest($method, $handler, $data = null, $url = null, $headers = null)
    {
        $url = $url === null ? $this->getUrl($handler) : $url;
        $headers = $headers === null ? $this->getHeaders() : $headers;

        $response = $this->request($method, $url, $headers, $data);

        $decodedContent = $response['content'] ? json_decode($response['content'], true) : $response['content'];

        $this->transactionLogService->create([
            'status' => $response['status'],
            'date' => $response['date'],
            'request' => $data,
            'response' => $decodedContent,
            'handler' => $handler,
            'job_id' => Arr::get($this->entity, 'job_id'),
            'service_connect_id' => null
        ]);

        if (!in_array($response['status'], [200, 201, 204])) {
            throw new BadResponseException('reasone', $response['status']);
        }

        return $decodedContent;
    }

    protected function request($method, $url, $headers, $data = null)
    {
        switch ($method) {
            case 'get' :
                $response = $this->httpRequestService->sendGet($url, $data, $headers);
                break;
            case 'post' :
                $response = $this->httpRequestService->sendPost($url, $data, $headers);
                break;
            case 'patch' :
                $response = $this->httpRequestService->sendPatch($url, $data, $headers);
                break;
        }

        return [
            'status' => $response->getStatusCode(),
            'date' => $response->getHeaderLine('Date'),
            'content' => $response->getBody()->getContents()
        ];
    }

    protected function getUrl($action)
    {
        return env('SIMPRO_API_URL') . "api/v1.0/{$action}";
    }

    protected function getHeaders()
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken(),
        ];
    }
}
