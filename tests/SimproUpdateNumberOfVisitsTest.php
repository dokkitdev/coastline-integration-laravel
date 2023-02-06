<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproUpdateNumberOfVisitsTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    public function testUpdateNumberOfVisits()
    {
        $this->mockHttpRequestService($this->getJsonFixture('update_number_of_visits__requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('update_number_of_visits__transaction_logs_state.json', $transactionLog);
    }
}
