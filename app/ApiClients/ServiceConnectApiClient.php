<?php

namespace App\ApiClients;

use Illuminate\Support\Arr;

class ServiceConnectApiClient extends BaseApiClient
{
    protected $token = null;

    public function salesOrderPost($job, $site, $jobId)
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
            'TargetDateUtc' => $this->getValue($job['DueDate'], 'null'),
            'PriorityExternalId' => $this->getPriorityExternalId(Arr::get($job, 'ResponseTime.Name')),
            'OrderStatus' => 4,
            'JobDescription' => $this->getValue($job['Description'], 'null'),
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

        return $this->makeRequest($jobId, 'post', 'SalesOrder', $data);
    }

    protected function getValue($value, $default)
    {
        $value = trim($value);

        return empty($value) ? 'null' : $value;
    }

    public function refreshToken()
    {
        $this->token = null;
    }

    public function salesOrderPatch($job, $jobId)
    {
        $data = [
            'PrimaryOrderNumber' => $job['OrderNo'],
            'ContractExternalId' => 'CHL Contractors',
            'SecondaryOrderNumber' => $job['ID']
        ];

        return $this->makeRequest($jobId, 'patch', 'SalesOrder', $data);
    }

    public function bookSubcontractorOrderPost($orderNo, $jobId)
    {
        $data = [
            'PrimaryOrderNumber' => $orderNo,
            'SupplierExternalId' => 'S0452'
        ];

        $url = $this->getUrl('BookSubcontractorOrder');

        return $this->makeRequest($jobId, 'post', 'BookSubcontractorOrderPost', $data, $url);
    }

    public function bookSubcontractorOrderPatch($data, $jobId)
    {
        $url = $this->getUrl('BookSubcontractorOrder');

        return $this->makeRequest($jobId, 'patch', 'BookSubcontractorOrderPatch', $data, $url);
    }

    public function getToken($jobId)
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

        $response = $this->makeRequest($jobId, 'post', 'GetServiceConnectToken', $data, $url, $headers);

        $this->token = $response['access_token'];

        return $response['access_token'];
    }

    protected function getPriorityExternalId($responseTimeName)
    {
        switch (trim($responseTimeName)) {
            case 'Planned work - No response time required':
                return '30 Planned Works';
            case '1 - EMERGENCY - Responsive Repair (within 4 hours)':
                return '01 Day Emergency';
            case '2 - URGENT - Responsive Repair (within 24 hours)':
                return '05 Day Urgent';
            case '3 - ROUTINE - Responsive Repairs (within 30 days)':
                return '20 Day Routine';
            default:
                return '60 Planned Maint';
        }
    }

    protected function getUrl($action)
    {
        return env('SERVICE_CONNECT_API_URL') . "API/{$action}";
    }

    protected function getHeaders($jobId = null)
    {
        return [
            'Accept' => 'application/json; version=3',
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->getToken($jobId)
        ];
    }
}