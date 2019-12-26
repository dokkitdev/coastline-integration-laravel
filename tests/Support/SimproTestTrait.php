<?php

namespace App\Tests\Support;

use Illuminate\Support\Arr;
use RonasIT\Support\Services\HttpRequestService;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Psr7\Request;

trait SimproTestTrait
{
    use MockClassTrait;

    public function mockScheduleCreatedExceptionRequests()
    {
        $this->mockClass(HttpRequestService::class, [
            [
                'method' => 'send',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetJob_response_error.json'
            ]
        ]);

//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetJob_response_error.json'
//            ]
//        ]);
    }

    public function mockScheduleCreatedSuccessrequests()
    {
        $this->mockClass(HttpRequestService::class, [
            [
                'method' => 'send',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetSite_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ]
        ]);

//        $this->mockClass(ServiceConnectService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ]
//        ]);
//
//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetJob_response_success_Workflow2.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetSite_response_success.json'
//            ]
//        ]);
    }

    public function mockJobDeletedSuccessRequests()
    {
        $this->mockClass(HttpRequestService::class, [
            [
                'method' => 'send',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetSite_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ]
        ]);

//        $this->mockClass(ServiceConnectService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ]
//        ]);
//
//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetSite_response_success.json'
//            ]
//        ]);
    }

    public function mockJobUpdatedSuccessRequests()
    {
        $this->mockClass(HttpRequestService::class, [
            [
                'method' => 'send',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetSite_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ],
        ]);

//        $this->mockClass(ServiceConnectService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ],
//        ]);
//
//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetJob_response_success_Workflow2.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetSite_response_success.json'
//            ]
//        ]);
    }

    public function mockJobCreatedSuccessWorkflow2Requests()
    {
        $this->mockClass(HttpRequestService::class, [
            [
                'method' => 'send',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'send',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'SalesOrderPatch_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'BookSubcontractorOrderPost_response_success.json'
            ],
            [
                'method' => 'send',
                'result' => 'PatchJobCustomField_response_success.json'
            ],
        ]);

//        $this->mockClass(ServiceConnectService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'SalesOrderPatch_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPost_response_success.json'
//            ],
//        ]);
//
//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetJob_response_success_Workflow2.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'PatchJobCustomField_response_success.json'
//            ],
//        ]);
    }

    public function mockJobCreatedSuccessWorkflow1Requests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow1.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'SalesOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'PatchJob_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPost_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'PatchJobCustomField_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
        ]);

//        $this->mockClass(HttpRequestService::class, [
//            [
//                'method' => 'send',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'GetJob_response_success_Workflow1.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'GetSite_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'SalesOrderPost_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'PatchJob_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'BookSubcontractorOrderPost_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'PatchJobCustomField_response_success.json'
//            ],
//            [
//                'method' => 'send',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ],
//        ]);

//        $this->mockClass(ServiceConnectService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetServiceConnectToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'SalesOrderPost_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPost_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'BookSubcontractorOrderPatch_response_success.json'
//            ],
//        ]);
//
//        $this->mockClass(SimproService::class, [
//            [
//                'method' => 'request',
//                'result' => 'GetSimproToken_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetJob_response_success_Workflow1.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'GetSite_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'PatchJob_response_success.json'
//            ],
//            [
//                'method' => 'request',
//                'result' => 'PatchJobCustomField_response_success.json'
//            ],
//        ]);
    }

    protected function mockHttpRequestService(array $requestsChain = [], $className = HttpRequestService::class)
    {
        $mock = $this->createHttpRequestServiceMock([], $className);

        foreach ($requestsChain as $index => $request) {
            $returnMethod = 'willReturn';

            $response = $this->makeResponse(
                Arr::get($request, 'response.fixture'),
                Arr::get($request, 'response.status_code', 200),
                Arr::get($request, 'response.headers', [])
            );

//            if ($response->getStatusCode() >= 400) {
//                $returnMethod = 'willThrowException';
//                $response = $this->createClientException($response);
//            }

            $mock
                ->expects($this->at($index))
                ->method("send{$request['type']}")
                //->with(...$request['arguments'])
                ->$returnMethod($response);
        }

        $this->app->instance($className, $mock);
    }

    protected function makeResponse($fixture = null)
    {
        $response = is_array($fixture) ? json_encode($fixture) : $this->getJsonFixture($fixture, true);

        $status = $response['status'];
        $headers = ['Date' => $response['date']];
        $response = $response['content'];

        return new GuzzleResponse($status, $headers, $response);
    }

    protected function createClientException($response)
    {
        return new ClientException($response->getReasonPhrase(), new Request('type', 'url'), $response);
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