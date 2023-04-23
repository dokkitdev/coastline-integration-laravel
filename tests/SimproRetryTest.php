<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproRetryTest extends TestCase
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
            ['test_case' => 'handle_retries__check_all_failed_requests_are_marked_to_retry'],
            ['test_case' => 'handle_retries__check_retried_request_failed_again__initial_request_failed'],
            ['test_case' => 'handle_retries__check_retried_request_failed_again__additional_request_failed'],
            ['test_case' => 'handle_retries__success'],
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
