<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use function GuzzleHttp\json_decode;

/**
 * @property Client $guzzle
 * @property ServiceConnectService $serviceConnectService
 */
class SimproService
{
    protected $serviceConnectService;
    protected $guzzle;
    protected $token = null;

    public function __construct()
    {
        $this->guzzle = app(Client::class);
        $this->serviceConnectService = app(ServiceConnectService::class);
    }

    public function requestVerification($header, $body, $secret)
    {
        return hash_equals($header, hash_hmac('sha1', $body, $secret));
    }

    public function webhookHandler($data)
    {
        switch ($data['ID']) {
            case 'job.created':
                $this->jobCreated($data);
                break;
        }
    }

    protected function jobCreated($data)
    {
        $companyId = $data['reference']['companyID'];
        $jobId = $data['reference']['jobID'];

        $job = $this->getJobRequest($companyId, $jobId);

        if (empty($job['OrderNo'])) {
            $siteId = $job['Site']['ID'];

            $site = $this->getSiteRequest($companyId, $siteId);

            $salesOrder = $this->serviceConnectService->salesOrderRequest($job, $site);
        }

        return true;
    }

    protected function getJobRequest($companyId, $jobId)
    {
        $action = 'companies/'.$companyId.'/jobs/'.$jobId;
        $query = [
            'display' => 'all'
        ];

        return $this->request('get', $action, $query);
    }

    protected function getSiteRequest($companyId, $siteId)
    {
        $action = 'companies/'.$companyId.'/sites/'.$siteId;

        return $this->request('get', $action);
    }

    protected function request($method, $action, $query = null)
    {
        $url = env('SIMPRO_API_URL') . 'api/v1.0/' . $action;

        $response = $this->guzzle->request($method, $url, [
            RequestOptions::VERIFY => false,
            RequestOptions::HEADERS => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->getToken()
            ],
            RequestOptions::QUERY => $query
        ]);

        return json_decode($response->getBody()->getContents(), true);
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
            RequestOptions::VERIFY => false,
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
}