<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class EicrSiteAttachmentsHistoryTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
        'eicr_site_attachments_histories',
    ];

    public function getTestEICRSiteAttachmentsHistoryData()
    {
        return [
            ['common'],
        ];
    }

    /**
     * @dataProvider getTestEICRSiteAttachmentsHistoryData
     * @providedTestCase
     */
    public function testEICRSiteAttachmentsHistory()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('eicr_site_attachments_histories', 'eicr_site_attachments_histories_state.json');
        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }
}
