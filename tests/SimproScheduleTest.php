<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;
use Symfony\Component\HttpFoundation\Response;

class SimproScheduleTest extends TestCase
{
    use SimproTestTrait;

    public function testScheduleCreatedSuccess()
    {
        $this->collapseMocks([
            $this->mockScheduleCreatedSuccessRequests(),
            $this->mockScheduleCreatedExceptionRequests()
        ]);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('schedule_created_webhook_success.json', $transactionLog);
    }
}
