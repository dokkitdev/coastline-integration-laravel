<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproMOTUpdateTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestRetryTransactionsData()
    {
        return [
            ['test_case' => 'common'],
        ];
    }

    /** @dataProvider getTestRetryTransactionsData */
    public function testRetryTransactions($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);
    }
}
