<?php

namespace App\Tests\Support;

use Illuminate\Support\Arr;
use RonasIT\Support\Services\HttpRequestService;
use GuzzleHttp\Psr7\Response as GuzzleResponse;

trait SimproCP12TestTrait
{
    use MockClassTrait;

    public function mockUpdateMOTRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo([
                        'grant_type' => 'client_credentials',
                        'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                        'client_secret' => 'e6acde1064',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSimproToken_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetServiceLevels_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/1943'),
                    $this->equalTo([
                        'Value' => '2018-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
        ]);
    }

    public function mockCP12JobReparseRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo([
                        'grant_type' => 'client_credentials',
                        'client_id' => 'fake_simpro_client_id',
                        'client_secret' => 'fake_simpro_client_secret',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSimproToken_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success_two_asset.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success_today.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetServiceLevels_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/357'),
                    $this->equalTo([
                        'Value' => '2019-07-26'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/1912'),
                    $this->equalTo([
                        'Value' => '2018-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/75'),
                    $this->equalTo([
                        'ServiceDate' => '2020-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetServiceLevels_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974/customFields/47'),
                    $this->equalTo([
                        'Value' => '2018-11-11'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/1943'),
                    $this->equalTo([
                        'Value' => '2018-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
        ]);
    }

    public function mockCP12JobUpdatedRequests($noTest = false)
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo([
                        'grant_type' => 'client_credentials',
                        'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                        'client_secret' => 'e6acde1064',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSimproToken_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer f0c7096584aa8a24cff2e7293f08ceeb6acbd2ed',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_4213.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => $noTest ? 'GetAsset_success_no_test.json' : 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer f0c7096584aa8a24cff2e7293f08ceeb6acbd2ed',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_4213.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                       'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success_two_asset.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success_today.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetServiceLevels_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/357'),
                    $this->equalTo([
                        'Value' => '2019-07-26'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/1912'),
                    $this->equalTo([
                        'Value' => '2018-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/75'),
                    $this->equalTo([
                        'ServiceDate' => '2020-08-02'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetServiceLevels_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974/customFields/47'),
                    $this->equalTo([
                        'Value' => '2018-11-11'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchJobCustomField_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/customFields/1943'),
                    $this->equalTo([
                        'Value' => '2019-11-11'
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'PatchAssetCustomField_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_success.json'
                ]
            ],
        ]);
    }

    public function mockCP12JobUpdatedWithoutJobRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo([
                        'grant_type' => 'client_credentials',
                        'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                        'client_secret' => 'e6acde1064',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetSimproToken_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/4213'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer f0c7096584aa8a24cff2e7293f08ceeb6acbd2ed',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_4213.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/jobs/46974'),
                    $this->equalTo([
                        'display' => 'all',
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetJob_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/customerAssets/'),
                    $this->equalTo([
                        'Site.ID' => 24106,
                        'AssetType.ID' => 149
                    ]),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetType_success.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAsset_success_today.json'
                ]
            ],
            [
                'type' => 'get',
                'arguments' => [
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/api/v1.0/companies/2/sites/24106/assets/235/serviceLevels/'),
                    $this->equalTo(null),
                    $this->equalTo([
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer 993307bf11ab004e0aac52efc3d37c1b875243d7',
                    ])
                ],
                'response' => [
                    'fixture' => 'GetAssetServiceLevels_success.json'
                ]
            ],
        ]);
    }

    protected function mockHttpRequestService(array $requestsChain = [], $className = HttpRequestService::class)
    {
        $mock = $this->createHttpRequestServiceMock([], $className);

        foreach ($requestsChain as $index => $request) {
            $returnMethod = 'willReturn';

            $response = $this->makeResponse(Arr::get($request, 'response.fixture'));

            $mock
                ->expects($this->at($index))
                ->method("send{$request['type']}")
                ->$returnMethod($response);
        }

        $this->app->instance($className, $mock);
    }

    protected function makeResponse($fixture = null)
    {
        $response = is_array($fixture) ? json_encode($fixture) : $this->getJsonFixture($fixture, true);

        return new GuzzleResponse($response['status'], $response['headers'], $response['content']);
    }

    private function createHttpRequestServiceMock($additionalMethods = [], $className = HttpRequestService::class)
    {
        $methods = array_merge($additionalMethods, [
            'sendGet',
            'sendPost',
            'sendPut',
            'sendDelete',
            'sendPatch'
        ]);

        return $this->getMockBuilder($className)->setMethods($methods)->getMock();
    }
}