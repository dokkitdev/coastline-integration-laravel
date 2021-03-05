<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproCP12TestTrait;

class SimproMOTUpdateTest extends TestCase
{
    use SimproCP12TestTrait;

    public function testRetryTransactions()
    {
        $this->mockUpdateMOTRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('check_mot_update_transactions.json', $transactionLog);
    }
}
