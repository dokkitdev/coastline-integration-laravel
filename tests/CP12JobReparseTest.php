<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class CP12JobReparseTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestReparseTransactionsData()
    {
        return [
            ['test_case' => 'common'],
        ];
    }

    /** @dataProvider getTestReparseTransactionsData */
    public function testReparseTransactions($testCase)
    {
        config()->set('app.simpro_job_do', false);

        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);
    }
}
