<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproScheduleTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestScheduleCreatedData()
    {
        return [
            ['test_case' => 'common'],
            ['test_case' => 'ready_to_invoice_has_been_sent'],

            ['test_case' => 'book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__success'],
            ['test_case' => 'book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__error_again'],
            ['test_case' => 'book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__new_error'],
            ['test_case' => 'book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_not_more_8'],

            ['test_case' => 'book_subcontractor_order_patch_error__incorrect_subcontract_order_id'],
        ];
    }

    /** @dataProvider getTestScheduleCreatedData */
    public function testScheduleCreated($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);

        $this->assertMultipleMailsEquals($this->getJsonFixture("{$testCase}/mails.json"));
    }
}
