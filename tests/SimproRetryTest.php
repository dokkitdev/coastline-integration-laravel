<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;

class SimproRetryTest extends TestCase
{
    use SimproTestTrait;

    public function testRetryTransactions()
    {
        $this->mockRetryTransactionsRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('check_retry_transactions.json', $transactionLog);
    }
}
