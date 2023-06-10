<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproRetryTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestRetryTransactionsData()
    {
        return [
            ['common'],
            ['handle_retries__check_all_failed_requests_are_marked_to_retry'],
            ['handle_retries__check_retried_request_failed_again__initial_request_failed'],
            ['handle_retries__check_retried_request_failed_again__additional_request_failed'],
            ['handle_retries__success'],
        ];
    }

    /**
     * @dataProvider getTestRetryTransactionsData
     * @providedTestCase
     */
    public function testRetryTransactions()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }
}
