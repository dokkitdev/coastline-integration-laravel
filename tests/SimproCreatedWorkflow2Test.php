<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproCreatedWorkflow2Test extends TestCase
{
    use SimproTestTrait;

    public function testJobCreatedSuccessWorkflow2()
    {
        $this->mockJobCreatedSuccessWorkflow2Requests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_created_success_workflow2.json', $transactionLog);
    }
}
