<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class EicrSiteAttachmentsHistoryTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;
    protected $originEicrSiteAttachmentsHistories;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState',
        'eicr_site_attachments_histories' => 'originEicrSiteAttachmentsHistories',
    ];

    public function getTestEICRSiteAttachmentsHistoryData()
    {
        return [
            ['test_case' => 'common'],
        ];
    }

    /** @dataProvider getTestEICRSiteAttachmentsHistoryData */
    public function testEICRSiteAttachmentsHistory($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('eicr_site_attachments_histories', "{$testCase}/eicr_site_attachments_histories_state.json", $this->originEicrSiteAttachmentsHistories);
        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);

        $this->assertMultipleMailsEquals($this->getJsonFixture("{$testCase}/mails.json"));
    }
}
