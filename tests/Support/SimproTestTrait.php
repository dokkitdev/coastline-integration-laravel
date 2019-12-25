<?php

namespace App\Tests\Support;

use App\Services\ServiceConnectService;
use App\Services\SimproService;

trait SimproTestTrait
{
    use MockClassTrait;

    public function mockScheduleCreatedExceptionRequests()
    {
        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetJob_response_error.json'
            ]
        ]);
    }

    public function mockScheduleCreatedSuccessrequests()
    {
        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ]
        ]);

        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetSite_response_success.json'
            ]
        ]);
    }

    public function mockJobDeletedSuccessRequests()
    {
        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ]
        ]);

        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetSite_response_success.json'
            ]
        ]);
    }

    public function mockJobUpdatedSuccessRequests()
    {
        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ],
        ]);

        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetSite_response_success.json'
            ]
        ]);
    }

    public function mockJobCreatedSuccessWorkflow2Requests()
    {
        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'SalesOrderPatch_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPost_response_success.json'
            ],
        ]);

        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetJob_response_success_Workflow2.json'
            ],
            [
                'method' => 'request',
                'result' => 'PatchJobCustomField_response_success.json'
            ],
        ]);
    }

    public function mockJobCreatedSuccessWorkflow1Requests()
    {
        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'SalesOrderPost_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPost_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'BookSubcontractorOrderPatch_response_success.json'
            ],
        ]);

        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetJob_response_success_Workflow1.json'
            ],
            [
                'method' => 'request',
                'result' => 'GetSite_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'PatchJob_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'PatchJobCustomField_response_success.json'
            ],
        ]);
    }
}