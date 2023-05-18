<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class UpdateLogTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'update_logs',
    ];

    public function getTestUpdateLogTest()
    {
        return [
            [
                'mock' => 'mockCP12AttachmentsSaving',
                'command' => 'transactions:save-to-update-log cp12_attachments',
                'test_case' => 'cp12_attachment_saving',
            ],
            [
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
                'test_case' => 'cp12_attachment_handle',
            ],
            [
                'mock' => 'mockEICRFilesSitesSaving',
                'command' => 'transactions:save-to-update-log eicr_files_sites',
                'test_case' => 'eicr_files_sites_saving',
            ],
            [
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
                'test_case' => 'eicr_files_sites_handle',
            ],
            [
                'mock' => 'mockEICRFilesSitesSaving',
                'command' => 'transactions:save-to-update-log eicr_cron_job',
                'test_case' => 'eicr_cron_job_saving',
            ],
            [
                'mock' => 'mockUpdateLogHandle',
                'command' => 'simpro:handle',
                'test_case' => 'eicr_cron_job_handle',
            ],
            [
                'mock' => null,
                'command' => 'transactions:send-missing-eicr',
                'test_case' => 'send_missing_eicr',
            ],
        ];
    }

    /**
     * @dataProvider getTestUpdateLogTest
     * @providedTestCase
     */
    public function testCP12AttachmentsSaving($mock, $command)
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan($command, [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('update_logs', 'update_logs_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }
}
