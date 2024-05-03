<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproUpdatedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
        'sent_post_audit_attachments',
    ];

    public function getTestJobUpdatedData()
    {
        return [
            ['any_status__no_before_logged_job'],
            ['any_status__unknown_customer'],
            ['any_status__any_http_exception'],
            ['any_status__status_not_changed'],
            ['common'],
            ['status_no_access'],
            ['status_job_cancelled'],
            ['status_job_cancelled__duplicate'],
            ['completed_statuses'],
            ['ready_to_invoice__book_subcontractor_order_patch_error__exceeds_variation_limit__secondary_order_number_not_null'],
            ['ready_to_invoice__book_subcontractor_order_patch_error__exceeds_variation_limit__secondary_order_number_null'],
            ['webhook__job_created__status_completed__ready_to_invoice_not_sent_previously__processed'],
            ['webhook__job_created__status_completed__ready_to_invoice_sent_previously__skipped'],
            ['webhook__job_status__status_completed__ready_to_invoice_not_sent_previously__processed'],
            ['webhook__job_status__status_completed__ready_to_invoice_sent_previously__skipped'],
            ['webhook__job_status__webhook_with_description_not_invoice_total_adjusted'],
            ['webhook__job_status__invoice_total_adjusted__job_quantity_above_500'],
            ['webhook__job_status__invoice_total_adjusted__sales_order_quantity_0'],
            ['webhook__job_status__invoice_total_adjusted__sales_order_empty_job_codes'],
            ['webhook__job_status__invoice_total_adjusted__sales_order_quantity_negative'],
            ['webhook__job_status__invoice_total_adjusted__sales_order_quantity_positive'],
            ['webhook__job_stage_invoiced__status_completed__ready_to_invoice_not_sent_previously__webhook_processed_previously__processed'],
            ['webhook__job_stage_invoiced__status_completed__ready_to_invoice_not_sent_previously__webhook_not_processed_previously__processed'],
            ['webhook__job_stage_invoiced__status_completed__ready_to_invoice_sent_previously__webhook_processed_previously__processed'],
            ['webhook__job_stage_invoiced__status_completed__ready_to_invoice_sent_previously__webhook_not_processed_previously__skipped'],
            ['book_subcontractor_order_patch_error__error_after_retry__finished_with_error__1'], //ready_to_invoice (general error) -> add_cost (general error)
            ['book_subcontractor_order_patch_error__error_after_retry__finished_with_error__2'], //ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (general error)
            ['book_subcontractor_order_patch_error__error_after_retry__finished_with_error__3'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit) -> ready_to_invoice (general_error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit)
            ['book_subcontractor_order_patch_error__error_after_retry__finished_with_error__4'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (incorrect subcontract)
            ['book_subcontractor_order_patch_error__error_after_retry__finished_successfully'], //ready_to_invoice (incorrect subcontract) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (exceeds variation limit) -> ready_to_invoice (general error) -> add_cost (success) -> ready_to_invoice (success)
            ['webhook_job_updated__response_time_not_changed'],
            ['webhook_job_updated__response_time_not_changed__actual_and_previous_jobs_without_response_time'],
            ['webhook_job_updated__response_time_changed'],
            ['webhook_job_updated__response_time_changed__actual_job_without_response_time'],
            ['webhook_job_updated__response_time_changed__previous_job_without_response_time'],
        ];
    }

    /**
     * @dataProvider getTestJobUpdatedData
     * @providedTestCase
     */
    public function testJobUpdated()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }

    public function getTestSendPostAuditAttachmentsData()
    {
        return [
            ['post_audit_report_status__check_post_audit_attachments_sent'],
            ['post_audit_report_status__check_post_audit_attachments_sent__electric_planed_maintenance_cost_center'],
            ['not_post_audit_report_status__check_post_audit_attachments_not_sent'],
        ];
    }

    /**
     * @dataProvider getTestSendPostAuditAttachmentsData
     * @providedTestCase
     */
    public function testSendPostAuditAttachments()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
        $this->assertChangesEqualsFixture('sent_post_audit_attachments', 'sent_post_audit_attachments_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }
}
