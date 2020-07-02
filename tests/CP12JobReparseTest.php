<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproCP12TestTrait;

class CP12JobReparseTest extends TestCase
{
    use SimproCP12TestTrait;

    public function testReparseTransactions()
    {
        $this->mockCP12JobReparseRequests();

        config()->set('app.simpro_job_do', false);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('check_reparse_transactions.json', $transactionLog);
    }
}
