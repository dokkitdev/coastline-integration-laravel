<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproDeletedTest extends TestCase
{
    use SimproTestTrait;

    public function testJobDeletedSuccess()
    {
        $this->mockJobDeletedSuccessRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_deleted_webhook_success.json', $transactionLog);
    }
}
