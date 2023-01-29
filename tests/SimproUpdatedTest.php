<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproUpdatedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestJobUpdatedData()
    {
        return [
            ['test_case' => 'any_status__no_before_logged_job'],
            ['test_case' => 'any_status__unknown_customer'],
            ['test_case' => 'any_status__any_http_exception'],
            ['test_case' => 'any_status__status_not_changed'],
            ['test_case' => 'common'],
            ['test_case' => 'status_no_access'],
            ['test_case' => 'status_job_cancelled'],
            ['test_case' => 'status_job_cancelled__duplicate'],
            ['test_case' => 'completed_statuses'],
            ['test_case' => 'status_completed__exists_book_subcontractor_order_patch_ready_to_invoice'],
        ];
    }

    /** @dataProvider getTestJobUpdatedData */
    public function testJobUpdated($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);

        $this->assertMultipleMailsEquals($this->getJsonFixture("{$testCase}/mails.json"));
    }
}
