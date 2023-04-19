<?php

namespace App\ApiClients;

use App\Services\TransactionLogService;

class SimproApiClient extends BaseApiClient
{
    protected const MAX_PAGE_SIZE = 250;

    protected $token = null;

    public function getToken($jobId)
    {
        if (!empty($this->token)) {
            return $this->token;
        }

        $url = config('app.simpro_api_url') . 'oauth2/token';;
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        ];
        $data = [
            'grant_type' => config('app.simpro_grant_type'),
            'client_id' => config('app.simpro_client_id'),
            'client_secret' => config('app.simpro_client_secret')
        ];

        $response = $this->makeRequest($jobId, 'post', 'GetSimproToken', $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    public function refreshToken()
    {
        $this->token = null;
    }

    public function getAssetType($companyId, $jobId, $siteId, $assetTypeId)
    {
        $url = $this->getUrl("companies/{$companyId}/customerAssets/");
        $data = [
            'Site.ID' => $siteId,
            'AssetType.ID' => $assetTypeId
        ];

        return $this->makeRequest($jobId, 'get', 'GetAssetType', $data, $url);
    }

    public function getAsset($companyId, $jobId, $siteId, $assetId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/assets/{$assetId}");

        return $this->makeRequest($jobId, 'get', 'GetAsset', null, $url);
    }

    public function getAssetServiceLevels($companyId, $jobId, $siteId, $assetId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/assets/{$assetId}/serviceLevels/");

        return $this->makeRequest($jobId, 'get', 'GetAssetServiceLevels', null, $url);
    }

    public function patchAssetServiceLevels($companyId, $jobId, $siteId, $assetId, $serviceLevelId, $serviceDate)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/assets/{$assetId}/serviceLevels/{$serviceLevelId}");
        $data = [
            'ServiceDate' => $serviceDate->format('Y-m-d')
        ];

        return $this->makeRequest($jobId, 'patch', 'PatchAssetServiceLevels', $data, $url);
    }

    public function patchAssetCustomFieldValue($companyId, $jobId, $siteId, $assetId, $customFieldId, $value)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/assets/{$assetId}/customFields/{$customFieldId}");
        $data = [
            'Value' => (string) $value
        ];

        return $this->makeRequest($jobId, 'patch', 'PatchAssetCustomField', $data, $url);
    }

    public function getJob($companyId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");
        $query = [
            'display' => 'all'
        ];

        return $this->makeRequest($jobId, 'get', TransactionLogService::HANDLER_GET_JOB, $query, $url);
    }

    public function getJobAttachments($companyId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/attachments/files/");
        $query = [
            'pageSize' => self::MAX_PAGE_SIZE
        ];

        return $this->makeRequest($jobId, 'get', 'GetJobAttachments', $query, $url);
    }

    public function getSiteAttachments($companyId, $siteId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/attachments/files/");
        $query = [
            'pageSize' => self::MAX_PAGE_SIZE,
            'columns' => 'ID,Filename,DateAdded'
        ];

        return $this->makeRequest($jobId, 'get', 'GetSiteAttachments', $query, $url);
    }

    public function downloadJobAttachment($companyId, $jobId, $attachmentId)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/attachments/files/{$attachmentId}");
        $query = [
            'display' => 'Base64'
        ];

        return $this->makeRequest($jobId, 'get', 'GetJobAttachment', $query, $url);
    }

    public function downloadSiteAttachment($companyId, $siteId, $attachmentId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/attachments/files/{$attachmentId}");
        $query = [
            'display' => 'Base64'
        ];

        return $this->makeRequest($jobId, 'get', 'GetSiteAttachment', $query, $url);
    }

    public function existsJobSchedule($companyId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/schedules/");
        $query = [
            'pageSize' => 1,
            'Type' => 'job',
            'Reference' => "{$jobId}-%",
        ];

        $scheduleResponse = $this->makeRequest($jobId, 'get', TransactionLogService::HANDLER_GET_SCHEDULE, $query, $url);

        return !empty($scheduleResponse);
    }

    public function countJobSchedules($companyId, $jobId)
    {
        $count = 0;
        $page = 1;

        $url = $this->getUrl("companies/{$companyId}/schedules/");

        do {
            $query = [
                'page' => $page,
                'pageSize' => self::MAX_PAGE_SIZE,
                'Type' => 'job',
                'Reference' => "{$jobId}-%",
            ];

            $response = $this->makeRequest($jobId, 'get', TransactionLogService::HANDLER_GET_SCHEDULE, $query, $url);

            $count += count($response);
            $page++;
        } while(!empty($response));

        return $count;
    }

    public function patchJob($companyId, $jobId, $data)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");

        return $this->makeRequest($jobId, 'patch', 'PatchJob', $data, $url);
    }

    public function patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value, $isString = true)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/customFields/{$customFieldId}");
        $data = [
            'Value' => $isString ? (string) $value : $value,
        ];

        $handler = "PatchJobCustomField_{$customFieldId}";

        return $this->makeRequest($jobId, 'patch', $handler, $data, $url);
    }

    public function getSite($companyId, $siteId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}");

        return $this->makeRequest($jobId, 'get', 'GetSite', null, $url);
    }

    public function postSiteAttachment($companyId, $siteId, $jobId, $data)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}/attachments/files/");

        return $this->makeRequest($jobId, 'post', 'PostSiteAttachment', $data, $url);
    }

    public function getUrl($action)
    {
        return config('app.simpro_api_url') . "api/v1.0/{$action}";
    }

    public function getHeaders($jobId = null)
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken($jobId),
        ];
    }

    protected function isRetriable($handler)
    {
        return in_array($handler, ['PatchJob', 'PatchJobCustomField_9', 'PatchJobCustomField_10']);
    }
}