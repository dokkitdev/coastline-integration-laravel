<?php

namespace App\Tests\Support;

use Illuminate\Support\Arr;
use RonasIT\Support\Services\HttpRequestService;
use GuzzleHttp\Psr7\Response as GuzzleResponse;

trait SimproTestTrait
{
    use MockClassTrait;

    public function mockScheduleCreatedExceptionRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetJob_response_error.json'
                ]
            ]
        ]);
    }

    public function mockScheduleCreatedSuccessrequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ]
        ]);
    }

    public function mockJobDeletedSuccessRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ]
        ]);
    }

    public function mockJobUpdatedSuccessRequests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetSite_response_success.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'BookSubcontractorOrderPatch_response_success.json'
                ]
            ],
        ]);
    }

    public function mockJobCreatedSuccessWorkflow2Requests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetSimproToken_response_success.json'
                ]
            ],
            [
                'type' => 'get',
                'response' => [
                    'fixture' => 'GetJob_response_success_Workflow2.json'
                ]
            ],
            [
                'type' => 'post',
                'response' => [
                    'fixture' => 'GetServiceConnectToken_response_success.json'
                ]
            ],
            [
                'type' => 'patch',
                'response' => [
                    'fixture' => 'SalesOrderPatch_response_success.json'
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
        ]);
    }

    public function mockJobCreatedSuccessWorkflow1Requests()
    {
        $this->mockHttpRequestService([
            [
                'type' => 'post',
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
                'type' => 'post',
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

        $status = $response['status'];
        $headers = ['Date' => $response['date']];
        $response = $response['content'];

        return new GuzzleResponse($status, $headers, $response);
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