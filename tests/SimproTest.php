<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproTest extends TestCase
{
    use SimproTestTrait;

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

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

        $response->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    public function testJobCreatedSuccessWorkflow1()
    {
        $this->mockJobCreatedSuccessWorkflow1Requests();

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow1.json', $transactionLog);
    }

    public function testJobCreatedSuccessWorkflow2()
    {
        $this->mockJobCreatedSuccessWorkflow2Requests();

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow2.json', $transactionLog);
    }

    public function testJobUpdatedSuccess()
    {
        $this->mockJobUpdatedSuccessRequests();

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_updated_webhook_success.json', $transactionLog);
    }

    public function testJobUpdatedException()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.updated',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #4213 has been updated.',
            'name' => 'Job',
            'action' => 'updated',
            'reference' => [
                'companyID' => 2,
                'jobID' => 0
            ],
            'date_triggered' => '2019-12-19T15:05:32+00:00'
        ], [
            'X-Response-Signature' => '08171de6499c69d18bda7f2dacdcdafe1b5e66d4'
        ]);

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_updated_webhook_exception.json', $transactionLog);
    }

    public function testJobDeletedSuccess()
    {
        $this->mockJobDeletedSuccessRequests();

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_deleted_webhook_success.json', $transactionLog);
    }

    public function testJobDeletedException()
    {
        $response = $this->json('post', '/simpro/webhook', [
            'ID' => 'job.deleted',
            'build' => 'enterprise-sandbox-uk.simprosuite.com',
            'description' => 'Job #46944 has been deleted.',
            'name' => 'Job',
            'action' => 'deleted',
            'reference' => [
                'companyID' => 2,
                'jobID' => 0
            ],
            'date_triggered' => '2019-12-20T15:21:00+00:00'
        ], [
            'X-Response-Signature' => '0c92592d84335b85af4672d64dd4742f313026e2'
        ]);

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('job_deleted_webhook_exception.json', $transactionLog);
    }

    public function testScheduleCreatedSuccess()
    {
        $this->mockScheduleCreatedSuccessrequests();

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

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_success.json', $transactionLog);
    }

    public function testScheduleCreatedException()
    {
        $this->mockScheduleCreatedExceptionRequests();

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

        $response->assertStatus(Response::HTTP_INTERNAL_SERVER_ERROR);

        $transactionLog = TransactionLog::query()->where('id', '>', 3)->get()->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_exception.json', $transactionLog);
    }
}
