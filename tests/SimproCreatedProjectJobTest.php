<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;

class SimproCreatedProjectJobTest extends TestCase
{
    use SimproTestTrait;

    public function testJobCreatedSuccessWorkflow1()
    {
        $this->mockJobCreatedSuccessProjectJobRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_created_success_project_job.json', $transactionLog);
    }

    public function testJobCreatedSuccessWorkflow1Over500()
    {
        $this->mockJobCreatedSuccessProjectJobRequestsOver500();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_created_success_project_job_over_500.json', $transactionLog);
    }
}
