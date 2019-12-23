<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Services\ServiceConnectService;
use App\Services\SimproService;
use App\Tests\Support\MockClassTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproTest extends TestCase
{
    use MockClassTrait;

    public function testWebhookSuccess()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'test.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Test #1 has been updated.',
            'name' => 'Test',
            'action' => 'updated',
            'reference' => [
                'testID' => 1
            ],
            'date_triggered' => '2019-12-18T11:52:29+00:00'
        ], [
            'X-Response-Signature' => 'f728460348453437dd9b70a16567a45ba15fe141'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $transactionLog = TransactionLog::query()->find(4)->toArray();

        $this->assertEqualsFixture('test_webhook_success.json', $transactionLog);
    }

    public function testWebhookIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'test.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Test #1 has been updated.',
            'name' => 'Test',
            'action' => 'updated',
            'reference' => [
                'testID' => 1
            ],
            'date_triggered' => '2019-12-18T11:52:29+00:00'
        ], [
            'X-Response-Signature' => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testJobCreatedSuccess()
    {
        $this->mockClass(SimproService::class, [
            [
                'method' => 'request',
                'arguments' => [
                    $this->equalTo('post'),
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo(array (
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    )),
                    $this->equalTo(array (
                        'grant_type' => 'client_credentials',
                        'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                        'client_secret' => 'e6acde1064',
                    )),
                    $this->equalTo(null),
                    $this->equalTo(null)
                ],
                'result' => 'GetSimproToken_response_success.json'
            ],
            [
                'method' => 'request',
                'arguments' => [
                    $this->equalTo('post'),
                    $this->equalTo('https://enterprise-sandbox-uk.simprosuite.com/oauth2/token'),
                    $this->equalTo(array (
                        'Accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    )),
                    $this->equalTo(array (
                        'grant_type' => 'client_credentials',
                        'client_id' => '3f9f54e78b4adea956c14f6582b5cd',
                        'client_secret' => 'e6acde1064',
                    )),
                    $this->equalTo(null),
                    $this->equalTo(null)
                ],
                'result' => 'GetJob_response_success.json'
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

        $this->mockClass(ServiceConnectService::class, [
            [
                'method' => 'request',
                'result' => 'GetServiceConnectToken_response_success.json'
            ],
            [
                'method' => 'request',
                'result' => 'SalesOrder_response_success.json'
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

        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.created',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been created.',
            'name' => 'Job',
            'action' => 'created',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213
            ],
            'date_triggered' => '2019-12-18T12:35:47+00:00'
        ], [
            'X-Response-Signature' => '28770c3cc7ffaf1adda20d8aa650c0e6738fcceb'
        ]);
//$response->dump();
        $response->assertStatus(Response::HTTP_OK);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();
        //$this->exportJson('job_created_success.json', $transactionLog);
        $this->assertEqualsFixture('job_created_success.json', $transactionLog);
    }

    public function testJobCreatedIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.created',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been created.',
            'name' => 'Job',
            'action' => 'created',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213
            ],
            'date_triggered' => '2019-12-18T12:35:47+00:00'
        ], [
            'X-Response-Signature' => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testJobUpdatedSuccess()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been updated.',
            'name' => 'Job',
            'action' => 'updated',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213
            ],
            'date_triggered' => '2019-12-19T15:05:32+00:00'
        ], [
            'X-Response-Signature' => 'd141e0cad29e7183a664984b0c655d31ee15d60a'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $transactionLog = TransactionLog::query()->find(4)->toArray();

        $this->assertEqualsFixture('job_updated_webhook_success.json', $transactionLog);
    }

    public function testJobUpdatedIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been updated.',
            'name' => 'Job',
            'action' => 'updated',
            'reference' => [
                'companyID' => 2,
                'jobID' => 4213
            ],
            'date_triggered' => '2019-12-19T15:05:32+00:00'
        ], [
            'X-Response-Signature' => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testJobDeletedSuccess()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.deleted',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #46944 has been deleted.',
            'name' => 'Job',
            'action' => 'deleted',
            'reference' => [
                'companyID' => 2,
                'jobID' => 46944
            ],
            'date_triggered' => '2019-12-20T15:21:00+00:00'
        ], [
            'X-Response-Signature' => '578d726dc875446b1d3c7bc29e33f75f1ee2066d'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $transactionLog = TransactionLog::query()->find(4)->toArray();

        $this->assertEqualsFixture('job_deleted_webhook_success.json', $transactionLog);
    }

    public function testJobDeletedIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.deleted',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #46944 has been deleted.',
            'name' => 'Job',
            'action' => 'deleted',
            'reference' => [
                'companyID' => 2,
                'jobID' => 46944
            ],
            'date_triggered' => '2019-12-20T15:21:00+00:00'
        ], [
            'X-Response-Signature' => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function testScheduleCreatedSuccess()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.schedule.created',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job schedule #530 has been created.',
            'name' => 'Job schedule',
            'action' => 'created',
            'reference' => [
                'companyID' => 2,
                'scheduleID' => 530,
                'jobID' => 4213,
                'sectionID' => 2362,
                'costCenterID' => 2634
            ],
            'date_triggered' => '2019-12-22T07:58:37+00:00'
        ], [
            'X-Response-Signature' => '3c9f82a2df49d28f9b326bf38cac7001a194934a'
        ]);

        $response->assertStatus(Response::HTTP_OK);

        $transactionLog = TransactionLog::query()->find(4)->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_success.json', $transactionLog);
    }

    public function testScheduleCreatedIsNotVerify()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.schedule.created',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job schedule #530 has been created.',
            'name' => 'Job schedule',
            'action' => 'created',
            'reference' => [
                'companyID' => 2,
                'scheduleID' => 530,
                'jobID' => 4213,
                'sectionID' => 2362,
                'costCenterID' => 2634
            ],
            'date_triggered' => '2019-12-22T07:58:37+00:00'
        ], [
            'X-Response-Signature' => ''
        ]);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
