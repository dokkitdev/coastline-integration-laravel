<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproUpdatedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;
    protected $originSentPostAuditAttachmentsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState',
        'sent_post_audit_attachments' => 'originSentPostAuditAttachmentsState',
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
            ['test_case' => 'ready_to_invoice__book_subcontractor_order_patch_error__exceeds_variation_limit__secondary_order_number_not_null'],
            ['test_case' => 'ready_to_invoice__book_subcontractor_order_patch_error__exceeds_variation_limit__secondary_order_number_null'],
            ['test_case' => 'webhook__job_created__status_completed__ready_to_invoice_not_sent_previously__processed'],
            ['test_case' => 'webhook__job_created__status_completed__ready_to_invoice_sent_previously__skipped'],
            ['test_case' => 'webhook__job_status__status_completed__ready_to_invoice_not_sent_previously__processed'],
            ['test_case' => 'webhook__job_status__status_completed__ready_to_invoice_sent_previously__skipped'],
            ['test_case' => 'webhook__job_status__webhook_with_description_not_invoice_total_adjusted'],
            ['test_case' => 'webhook__job_status__invoice_total_adjusted__job_quantity_above_500'],
            ['test_case' => 'webhook__job_status__invoice_total_adjusted__sales_order_quantity_0'],
            ['test_case' => 'webhook__job_status__invoice_total_adjusted__sales_order_no_quantity'],
            ['test_case' => 'webhook__job_status__invoice_total_adjusted__sales_order_quantity_negative'],
            ['test_case' => 'webhook__job_status__invoice_total_adjusted__sales_order_quantity_positive'],
            ['test_case' => 'webhook__job_stage_invoiced__status_completed__ready_to_invoice_not_sent_previously__webhook_processed_previously__processed'],
            ['test_case' => 'webhook__job_stage_invoiced__status_completed__ready_to_invoice_not_sent_previously__webhook_not_processed_previously__processed'],
            ['test_case' => 'webhook__job_stage_invoiced__status_completed__ready_to_invoice_sent_previously__webhook_processed_previously__processed'],
            ['test_case' => 'webhook__job_stage_invoiced__status_completed__ready_to_invoice_sent_previously__webhook_not_processed_previously__skipped'],
            ['test_case' => 'book_subcontractor_order_patch_error__error_after_retry__finished_with_error__1'], //ready_to_invoice (general error) -> add_cost (general error)
            ['test_case' => 'book_subcontractor_order_patch_error__error_after_retry__finished_with_error__2'], //ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (general error)
            ['test_case' => 'book_subcontractor_order_patch_error__error_after_retry__finished_with_error__3'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit) -> ready_to_invoice (general_error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit)
            ['test_case' => 'book_subcontractor_order_patch_error__error_after_retry__finished_with_error__4'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (incorrect subcontract)
            ['test_case' => 'book_subcontractor_order_patch_error__error_after_retry__finished_successfully'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (success)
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

    public function getTestSendPostAuditAttachmentsData()
    {
        return [
            ['test_case' => 'post_audit_report_status__check_post_audit_attachments_sent'],
            ['test_case' => 'not_post_audit_report_status__check_post_audit_attachments_not_sent'],
        ];
    }

    /** @dataProvider getTestSendPostAuditAttachmentsData */
    public function testSendPostAuditAttachments($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);
        $this->assertChangesEqualsFixture('sent_post_audit_attachments', "{$testCase}/sent_post_audit_attachments_state.json", $this->originSentPostAuditAttachmentsState);

        $this->assertMultipleMailsEquals($this->getJsonFixture("{$testCase}/mails.json"));
    }
}
