<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class UpdateLogTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected static $originUpdateLogsState;

    public function setUp(): void
    {
        parent::setUp();

        self::$originUpdateLogsState = self::$originUpdateLogsState ?? $this->getDataSet('update_logs');
    }

    public function getTestUpdateLogTest()
    {
        return [
            [
                'test_case' => 'cp12_attachment_saving',
                'mock' => 'mockCP12AttachmentsSaving',
                'command' => 'transactions:save-to-update-log cp12_attachments',
            ],
            [
                'test_case' => 'cp12_attachment_handle',
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
            ],
            [
                'test_case' => 'eicr_files_sites_saving',
                'mock' => 'mockEICRFilesSitesSaving',
                'command' => 'transactions:save-to-update-log eicr_files_sites',
            ],
            [
                'test_case' => 'eicr_files_sites_handle',
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
            ],
            [
                'test_case' => 'eicr_cron_job_saving',
                'mock' => 'mockEICRFilesSitesSaving',
                'command' => 'transactions:save-to-update-log eicr_cron_job',
            ],
            [
                'test_case' => 'eicr_cron_job_handle',
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
            ],
            [
                'test_case' => 'send_missing_eicr',
                'mock' => null,
                'command' => 'transactions:send-missing-eicr',
            ],
        ];
    }

    /** @dataProvider getTestUpdateLogTest */
    public function testCP12AttachmentsSaving($testCase, $mock, $command)
    {
        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan($command, [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('update_logs', "{$testCase}/update_logs_state.json", self::$originUpdateLogsState);

        $this->assertMultipleMailsEquals($this->getJsonFixture("{$testCase}/mails.json"));
    }
}
