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

        $transactionLog = TransactionLog::where('id', '>', 10)->get()->toArray();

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

    public function testSaveWebhookSuccess()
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
            'X-Response-Signature' => '28770c3cc7ffaf1adda20d8aa650c0e6738fcceb'
        ]);

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $transactionLog = TransactionLog::where('id', '>', 10)->get()->toArray();

        $this->assertEqualsFixture('save_webhook_success.json', $transactionLog);
    }

    public function testJobCreatedSuccessWorkflow1()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow1Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [11, 21])->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow1.json', $transactionLog);
    }

    public function testJobCreatedSuccessWorkflow2()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow2Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [11, 18])->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow2.json', $transactionLog);
    }

    public function testJobUpdatedSuccess()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow2Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [19, 29])->orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_updated_webhook_success.json', $transactionLog);
    }

    public function testJobDeletedSuccess()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow2Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [30, 34])->get()->toArray();

        $this->assertEqualsFixture('job_deleted_webhook_success.json', $transactionLog);
    }

    public function testScheduleCreatedSuccess()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow2Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [35, 41])->orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_success.json', $transactionLog);
    }

    public function testScheduleCreatedException()
    {
        $this->collapseMocks([
            $this->mockJobCreatedSuccessWorkflow2Requests(),
            $this->mockJobUpdatedSuccessRequests(),
            $this->mockJobDeletedSuccessRequests(),
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::whereBetween('id', [42, 44])->get()->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_exception.json', $transactionLog);
    }
}
