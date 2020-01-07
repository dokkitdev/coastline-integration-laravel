<?php

namespace App\ApiClients;

class SimproApiClient extends BaseApiClient
{
    protected $token = null;

    public function getToken($jobId)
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

        $response = $this->makeRequest($jobId, 'post', 'GetSimproToken', $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    public function refreshToken()
    {
        $this->token = null;
    }

    public function getJob($companyId, $jobId)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");
        $query = [
            'display' => 'all'
        ];

        return $this->makeRequest($jobId, 'get', 'GetJob', $query, $url);
    }

    public function patchJob($companyId, $jobId, $salesOrder)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}");
        $data = [
            'OrderNo' => $salesOrder['PrimaryOrderNumber']
        ];

        return $this->makeRequest($jobId, 'patch', 'PatchJob', $data, $url);
    }

    public function patchJobCustomField($companyId, $jobId, $customField, $bookSubContractorOrderResponse)
    {
        $url = $this->getUrl("companies/{$companyId}/jobs/{$jobId}/customFields/{$customField['CustomField']['ID']}");
        $data = [
            'Value' => (string) $bookSubContractorOrderResponse['SubcontractOrderId']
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
        return env('SIMPRO_API_URL') . "api/v1.0/{$action}";
    }

    public function getHeaders($jobId = null)
    {
        return [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken($jobId),
        ];
    }
}