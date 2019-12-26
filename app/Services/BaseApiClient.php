<?php

namespace App\Services;

use App\Exceptions\BadResponseException;
use GuzzleHttp\RequestOptions;
use RonasIT\Support\Services\HttpRequestService;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property TransactionLogService $transactionLogService
 * @property HttpRequestService $httpRequestService
 */
class BaseApiClient
{
    protected $transactionLogService;
    protected $httpRequestService;

    public function __construct()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->httpRequestService = app(HttpRequestService::class)->set(RequestOptions::HTTP_ERRORS, false);
    }

    protected function makeRequest($method, $handler, $data = null, $url = null, $headers = null)
    {
        $url = empty($url) ? $this->getUrl($handler) : $url;
        $headers = empty($headers) ? $this->getHeaders() : $headers;

        //$response = $this->request($method, $url, $headers, $data);

        $requestData = ($method === 'delete') ? $headers : $data;
        $method = "send{$method}";

        $response = $this->httpRequestService->$method($url, $requestData, $headers);

        $content = $this->httpRequestService->parseJsonResponse($response);

        $this->transactionLogService->create([
            'status' => $response['status'],
            'date' => $response['date'],
            'request' => $data,
            'response' => $content,
            'handler' => $handler,
            'service_connect_id' => null
        ]);

        if ($response['status'] >= Response::HTTP_BAD_REQUEST) {
            throw new BadResponseException('reasone', $response['status']);
        }

        return $content;
    }

    protected function getUrl($action)
    {
        return $action;
    }

    protected function getHeaders()
    {
        return [];
    }
}