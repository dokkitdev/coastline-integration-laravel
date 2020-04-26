<?php

namespace App\ApiClients;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Exception;

class SimproApiClient extends BaseApiClient
{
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

        return $this->makeRequest($jobId, 'get', 'GetJob', $query, $url);
    }

    public function getSchedules($companyId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/schedules/");
        $query = [
            'pageSize' => 1,
            'Reference' => $jobId . '%'
        ];

        return $this->makeRequest($jobId, 'get', 'GetSchedule', $query, $url);
    }

    public function patchJob($companyId, $jobId, $salesOrder)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");

        $data = [
            'OrderNo' => $salesOrder['PrimaryOrderNumber'],
        ];

        try {
            $targetDateUtc = Carbon::createFromFormat('Y-m-d\TH:i:s', Arr::get($salesOrder, 'TargetDateUtc'));
            $data['DueDate'] = $targetDateUtc->format('Y-m-d');
            $data['DueTime'] = $targetDateUtc->format('H:i');
        } catch (Exception $e) {}

        return $this->makeRequest($jobId, 'patch', 'PatchJob', $data, $url);
    }

    public function patchJobCustomFieldValue($companyId, $jobId, $customFieldId, $value)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/customFields/{$customFieldId}");
        $data = [
            'Value' => (string) $value
        ];

        return $this->makeRequest($jobId, 'patch', 'PatchJobCustomField', $data, $url);
    }

    public function getSite($companyId, $siteId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/sites/{$siteId}");

        return $this->makeRequest($jobId, 'get', 'GetSite', null, $url);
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
        return in_array($handler, ['PatchJob', 'PatchJobCustomField']);
    }
}