<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproCreatedWorkflow1Test extends TestCase
{
    use SimproTestTrait;

    public function testJobCreatedSuccessWorkflow1()
    {
        $this->mockJobCreatedSuccessWorkflow1Requests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow1.json', $transactionLog);
    }
}
