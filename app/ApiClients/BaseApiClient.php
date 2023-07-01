<?php

namespace App\ApiClients;

use App\Exceptions\ApiCallException;
use App\Exceptions\BadResponseException;
use App\Services\TransactionLogService;
use Carbon\Carbon;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Arr;
use PHPUnit\Framework\ExpectationFailedException;
use RonasIT\Support\Services\HttpRequestService;
use Symfony\Component\HttpFoundation\Response;
use Exception;

/**
 * @property TransactionLogService $transactionLogService
 * @property HttpRequestService $httpRequestService
 */
abstract class BaseApiClient
{
    protected $transactionLogService;
    protected $httpRequestService;

    public function __construct()
    {
        $this->transactionLogService = app(TransactionLogService::class);
        $this->httpRequestService = app(HttpRequestService::class);
    }

    public function getAsGenerator($url, $additionalFilters = [], $headers = [])
    {
        $page = 1;
        $url = $this->getUrl($url);

        do {
            $response = $this->httpRequestService->sendGet($url, array_merge($additionalFilters, [
                'page' => $page,
                'pageSize' => 250,
            ]), array_merge($this->getHeaders(), $headers));

            $result = $this->httpRequestService->parseJsonResponse($response);

            $page++;

            yield $result;
        } while (!empty($result));
    }

    protected function makeRequest($jobId, $method, $handler, $data = null, $url = null, $headers = null)
    {
        $url = empty($url) ? $this->getUrl($handler) : $url;
        $headers = empty($headers) ? $this->getHeaders($jobId) : $headers;

        $requestData = ($method === 'delete') ? $headers : $data;
        $method = "send{$method}";

        try {
            $response = $this
                ->httpRequestService
                ->set(RequestOptions::HTTP_ERRORS, false)
                ->$method($url, $requestData, $headers);
        } catch (Exception $exception) {
            if ((app()->environment() === 'testing') && ($exception instanceof ExpectationFailedException)) {
                throw $exception;
            }

            $this->transactionLogService->create([
                'status' => 999,
                'request' => $data,
                'response' => json_encode(['error' => $exception->getMessage()]),
                'handler' => $handler,
                'job_id' => $jobId
            ]);

            throw new ApiCallException($exception);
        }

        $content = $this->httpRequestService->parseJsonResponse($response);

        try {
            if ($handler === TransactionLogService::HANDLER_GET_JOB) {
                $date = Carbon::createFromFormat('Y-m-d\TH:i:s+', Arr::get($content, 'DateModified'))
                    ->format('Y-m-d H:i:s');
            } else {
                $date = Carbon::createFromFormat('D, d M Y H:i:s e', $response->getHeaderLine('Date'))
                    ->format('Y-m-d H:i:s');
            }
        } catch (Exception $e) {
            $date = null;
        }

        if (is_array($content)) {
            $contentData = Arr::except($content, 'Base64Data');
        } else {
            $contentData = $content;
        }

        $this->transactionLogService->create([
            'status' => $response->getStatusCode(),
            'date' => $date,
            'request' => $data,
            'response' => $contentData ?? $response->getReasonPhrase(),
            'handler' => $handler,
            'service_connect_id' => Arr::get($content, 'OrderNo') ?? Arr::get($content, 'PrimaryOrderNumber'),
            'job_id' => $jobId,
            'handle_status' => (($response->getStatusCode() > Response::HTTP_BAD_REQUEST) && ($response->getStatusCode() < Response::HTTP_INTERNAL_SERVER_ERROR) && $this->isRetriable($handler))
                ? TransactionLogService::HANDLE_STATUS_RETRY
                : null
        ]);

        if (($response->getStatusCode() >= Response::HTTP_BAD_REQUEST) && !$this->isRetriable($handler)) {
            throw new BadResponseException($response);
        }

        return $content;
    }

    abstract protected function isRetriable($handler);

    abstract protected function getUrl($action);

    abstract protected function getHeaders($jobId = null);

    abstract public function refreshToken();
}