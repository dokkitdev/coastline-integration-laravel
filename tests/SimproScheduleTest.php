<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproScheduleTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestScheduleCreatedData()
    {
        return [
            ['common'],
            ['ready_to_invoice_has_been_sent'],

            ['book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__success'],
            ['book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__error_again'],
            ['book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_more_8__new_error'],
            ['book_subcontractor_order_patch_error__order_does_not_exists__order_no_length_not_more_8'],

            ['book_subcontractor_order_patch_error__incorrect_subcontract_order_id'],
        ];
    }

    /**
     * @dataProvider getTestScheduleCreatedData
     * @providedTestCase
     */
    public function testScheduleCreated()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }
}
