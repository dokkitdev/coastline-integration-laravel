<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Arr;
use function GuzzleHttp\json_decode;

/**
 * @property Client $guzzle
 */
class ServiceConnectService
{
    protected $guzzle;

    protected $token = null;

    public function __construct()
    {
        $this->guzzle = app(Client::class);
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
            'PriorityExternalId' => $this->getPriorityExternalId($job['ResponseTime']['Name']),//TODO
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

        return $this->request('post', 'SalesOrder', $data);
    }

    public function salesOrderPatchRequest($job)
    {
        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'ContractExternalId' => 'CHL Contractors',
            'SecondaryOrderNumber' => $job['ID']
        ];

        return $this->request('patch', 'SalesOrder', $data);
    }

    public function bookSubcontractorOrderPostRequest($orderNo)
    {
        $data = [
            'PrimaryOrderNumber' => $orderNo,
            'SupplierExternalId' => 'S0452'
        ];

        return $this->request('post', 'BookSubcontractorOrder', $data);
    }

    public function bookSubcontractorOrderPatchRequest($bookSubContractorOrderResponse)
    {
        $data = [
            'PrimaryOrderNumber' => $bookSubContractorOrderResponse['PrimaryOrderNumber'],
            'SubcontractOrderId' => $bookSubContractorOrderResponse['SubcontractOrderId'],
            'CustomerExternalId' => $bookSubContractorOrderResponse['CustomerExternalId'],
            'CategoryExternalId' => '01 Order acknowledgement',
            'Comments' => '01 Order acknowledgement'
        ];

        return $this->request('patch', 'BookSubcontractorOrder', $data);
    }

    protected function request($method, $action, $data = null)
    {
        $url = env('SERVICE_CONNECT_API_URL') . 'API/' . $action;

        $response = $this->guzzle->request($method, $url, [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json; version=3',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->getToken()
            ],
            RequestOptions::JSON => $data,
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

        $url = env('SERVICE_CONNECT_API_URL') . 'token';

        $response = $this->guzzle->post($url, [
            RequestOptions::HEADERS => [
                'Content-Type' => 'application/x-www-form-urlencoded'
            ],
            RequestOptions::FORM_PARAMS => [
                'grant_type' => env('SERVICE_CONNECT_GRANT_TYPE'),
                'username' => env('SERVICE_CONNECT_USERNAME'),
                'password' => env('SERVICE_CONNECT_PASSWORD')
            ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        $this->token = $data['access_token'];

        return $data['access_token'];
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
}