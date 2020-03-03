<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproUpdatedTest extends TestCase
{
    use SimproTestTrait;

    public function testJobUpdatedSuccess()
    {
        $this->mockJobUpdatedSuccessRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_updated_webhook_success.json', $transactionLog);
    }
}
