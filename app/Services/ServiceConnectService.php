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

    public function salesOrderRequest($job, $site)
    {
        $data = [
            'PrimaryOrderNumber' => $job['ID'],
            'SecondaryOrderNumber' => $job['ID'],
            'Customer' => [
                'ExternalId' => 'ExternalId',//Arr::get($site, 'CustomFields.0.Value'),//TODO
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
            'PriorityExternalId' => 'PriorityExternalId',//$job['ResponseTime'],//TODO
            'OrderStatus' => 4,
            'JobDescription' => $job['Description'],
            'JobCodes' => [ //TODO do loop
                [
                    'Code' => '001101',
                    'Description' => Arr::get($job, 'Sections.CostCenters.Name'),
                    'ShortDescription' => Arr::get($job, 'Sections.CostCenters.Name'),
                    'StandardMinuteValue' => 60,
                    'Quantity' => 1
                ]
            ],
            'AutoCreateJobCodesForOrder' => true, //TODO
            'TwoToAttend' => false//Arr::get($site, 'CustomFields.1.Value')//TODO
        ];

        return $this->request('post', 'SalesOrder', $data);
    }

    protected function request($method, $action, $data = null)
    {
        $url = env('SERVICE_CONNECT_API_URL') . 'API/' . $action;

        $response = $this->guzzle->request($method, $url, [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json; version=2',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->getToken()
            ],
            RequestOptions::JSON => $data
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
}