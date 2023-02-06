<?php
namespace App\Services;

use App\ApiClients\ServiceConnectApiClient;
use App\Jobs\SendMailJob;
use App\Mails\AuthorizedOrderMail;
use Symfony\Component\HttpFoundation\Response;

/**
 * @property ServiceConnectApiClient $apiClient
 * @property TransactionLogService $transactionLogService
 */
class ServiceConnectService
{
    protected $apiClient;
    protected $transactionLogService;
    protected $token = null;

    public function __construct()
    {
        $this->apiClient = app(ServiceConnectApiClient::class);
        $this->transactionLogService = app(TransactionLogService::class);
    }

    public function webhookHandler($data)
    {
        $this->transactionLogService->create([
            'status' => Response::HTTP_OK,
            'handler' => 'ServiceConnectWebhook',
            'service_connect_id' => $data['OrderNo'],
            'response' => $data
        ]);

        $mail = new AuthorizedOrderMail(config('app.blueflame_email'), $data, $data['OrderNo']);
        dispatch(new SendMailJob($mail));

        return true;
    }
}