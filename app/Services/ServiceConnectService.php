<?php
namespace App\Services;

use App\Jobs\SendMailJob;
use App\Mails\AuthorisedOrderMail;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Arr;
use function GuzzleHttp\json_decode;

/**
 * @property Client $guzzle
 * @property TransactionLogService $transactionLogService
 */
class ServiceConnectService
{
    protected $guzzle;
    protected $token = null;
    protected $transactionLogService;

    public function __construct()
    {
        $this->guzzle = app(Client::class);
        $this->transactionLogService = app(TransactionLogService::class);
    }

    public function webhookHandler($data)
    {
        $this->transactionLogService->create([
            'status' => 200,
            'handler' => 'ServiceConnectWebhook',
            'sc_id' => $data['OrderNo'],
            'response' => $data
        ]);

        $mail = new AuthorisedOrderMail(env('BLUEFLAME_EMAIL'), $data);
        dispatch(new SendMailJob($mail));

        return true;
    }

    public function salesOrderPostRequest($job, $site)
    {
        $data = [
            'PrimaryOrderNumber' => $job['ID'],
            'SecondaryOrderNumber' => $job['ID'],
            'Customer' => [
                'ExternalId' => Arr::get($site, 'CustomFields.0.Value'),
                'OrganisationExternalId' => 'CHL',
                'Name' => $job['Site']['Name'],
                'PrimaryAddress' => [
                    'Line1' => $site['Address']['Address'],
                    'City' => $site['Address']['City'],
                    'Region' => $site['Address']['State'],
                    'PostCode' => $site['Address']['PostalCode'],
                ],
                'PrimaryContact' => [
                    'ExternalId' => Arr::get($site, 'CustomFields.0.Value'),
                    'FirstName' => $site['PrimaryContact']['GivenName'],
                    'LastName' => $site['PrimaryContact']['FamilyName'],
                    'EmailAddress' => $site['PrimaryContact']['Email']
                ],
            ],
            'ContractExternalId' => 'CHL Contractors',
            'TargetDateUtc' => $job['DueDate'],
            'PriorityExternalId' => $this->getPriorityExternalId($job['ResponseTime']['Name']),
            'OrderStatus' => 4,
            'JobDescription' => $job['Description'],
            'JobCodes' => [
                [
                    'Code' => '001101',
                    'Description' => Arr::get($job, 'Sections.0.CostCenters.0.Name'),
                    'ShortDescription' => Arr::get($job, 'Sections.0.CostCenters.0.Name'),
                    'StandardMinuteValue' => 60,
                    'Quantity' => 1
                ]
            ],
            'AutoCreateJobCodesForOrder' => true,
            'TwoToAttend' => (bool) Arr::get($site, 'CustomFields.1.Value')
        ];

        return $this->makeRequest('post', 'SalesOrder', $data);
    }

    public function salesOrderPatchRequest($job)
    {
        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'ContractExternalId' => 'CHL Contractors',
            'SecondaryOrderNumber' => $job['ID']
        ];

        return $this->makeRequest('patch', 'SalesOrder', $data);
    }

    public function bookSubcontractorOrderPostRequest($orderNo)
    {
        $data = [
            'PrimaryOrderNumber' => $orderNo,
            'SupplierExternalId' => 'S0452'
        ];

        $url = $this->getUrl('BookSubcontractorOrder');

        return $this->makeRequest('post', 'BookSubcontractorOrderPost', $data, null, $url);
    }

    public function bookSubcontractorOrderPatchRequest($data)
    {
        $url = $this->getUrl('BookSubcontractorOrder');

        return $this->makeRequest('patch', 'BookSubcontractorOrderPatch', $data, null, $url);
    }

    protected function getToken()
    {
        if (!empty($this->token)) {
            return $this->token;
        }

        $url = env('SERVICE_CONNECT_API_URL') . 'token';
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded'
        ];
        $data = [
            'grant_type' => env('SERVICE_CONNECT_GRANT_TYPE'),
            'username' => env('SERVICE_CONNECT_USERNAME'),
            'password' => env('SERVICE_CONNECT_PASSWORD')
        ];

        $response = $this->makeRequest('post', 'GetServiceConnectToken', null, $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    protected function getPriorityExternalId($responseTimeName)
    {
        switch (trim($responseTimeName)) {
            case 'Planned work - No response time required':
                $priorityExternalId = '30 Planned Works';
                break;
            case '1 - EMERGENCY - Responsive Repair (within 4 hours)':
                $priorityExternalId = '01 Day Emergency';
                break;
            case '2 - URGENT - Responsive Repair (within 24 hours)':
                $priorityExternalId = '05 Day Urgent';
                break;
            case '3 - ROUTINE - Responsive Repairs (within 30 days)':
                $priorityExternalId = '20 Day Routine';
                break;
            default: $priorityExternalId = '60 Planned Maint';
        }

        return $priorityExternalId;
    }

    protected function makeRequest($method, $handler, $json = null, $formParams = null, $url = null, $headers = null, $query = null)
    {
        $url = $url === null ? $this->getUrl($handler) : $url;
        $headers = $headers === null ? $this->getHeaders() : $headers;

        $response = $this->request($method, $url, $headers, $json, $formParams, $query);

        //TODO exception

        $decodedContent = $response['content'] ? json_decode($response['content'], true) : $response['content'];

//        file_put_contents($handler . '_response_success.json', json_encode([
//            'status' => $response['status'],
//            'date' => $response['date'],
//            'response' => $decodedContent,
//        ]));

        $this->transactionLogService->create([
            'status' => $response['status'],
            'date' => $response['date'],
            'request' => $json || $formParams,
            'response' => $decodedContent,
            'handler' => $handler,
            'sc_id' => null//TODO
        ]);

        return $decodedContent;
    }

    protected function request($method, $url, $headers, $json = null, $formParams = null, $query = null)
    {
        $response = $this->guzzle->request($method, $url, [
            RequestOptions::HTTP_ERRORS => false,
            RequestOptions::HEADERS => $headers,
            RequestOptions::QUERY => $query,
            RequestOptions::JSON => $json,
            RequestOptions::FORM_PARAMS => $formParams
        ]);

        return [
            'status' => $response->getStatusCode(),
            'date' => $response->getHeaderLine('Date'),
            'content' => $response->getBody()->getContents()
        ];
    }

    protected function getUrl($action)
    {
        return env('SERVICE_CONNECT_API_URL') . 'API/' . $action;
    }

    protected function getHeaders()
    {
        return [
            'Accept' => 'application/json; version=3',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken()
        ];
    }
}