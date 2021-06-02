<?php

namespace App\Tests;

use App\Mails\CP12AttachmentsMail;
use App\Mails\EICRAttachmentsMail;
use App\Mails\MissingEICRMail;
use App\Models\UpdateLog;
use App\Tests\Support\SimproTestTrait;

class UpdateLogTest extends TestCase
{
    use SimproTestTrait;

    public function testCP12AttachmentsSaving()
    {
        $this->mockCP12AttachmentsSaving();

        $this->artisan('transactions:save-to-update-log cp12_attachments', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('cp12_attachments_saving.json', $updateLogs);
    }

    public function testCP12AttachmentsHandle()
    {
        $this->mockUpdateLogHandle();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('cp12_attachments_handle.json', $updateLogs);

        $this->assertMailEquals(CP12AttachmentsMail::class, [
            [
                'emails' => 'customer.satisfactionsurvey@coastlinehousing.co.uk',
                'fixture' => 'cp12_attachments_email.html'
            ]
        ]);
    }

    public function testEICRFilesSitesSaving()
    {
        $this->mockEICRFilesSitesSaving();

        $this->artisan('transactions:save-to-update-log eicr_files_sites', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('eicr_files_sites_saving.json', $updateLogs);
    }

    public function testEICRFilesSitesHandle()
    {
        $this->mockUpdateLogHandle();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('eicr_files_sites_handle.json', $updateLogs);
    }

    public function testEICRCRONJobSaving()
    {
        $this->mockEICRFilesSitesSaving();

        $this->artisan('transactions:save-to-update-log eicr_cron_job', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('eicr_cron_job_saving.json', $updateLogs);
    }

    public function testEICRCRONJobHandle()
    {
        $this->mockUpdateLogHandle();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('eicr_cron_job_handle.json', $updateLogs);

        $this->assertMailEquals(EICRAttachmentsMail::class, [
            [
                'emails' => [
                    'customer.satisfactionsurvey@coastlinehousing.co.uk',
                    'ingest+coastline@tcwin.co.uk',
                ],
                'fixture' => 'eicr_attachments_email.html'
            ]
        ]);
    }

    public function testSendMissingEICR()
    {
        $this->artisan('transactions:send-missing-eicr', [])->assertExitCode(0);

        $this->assertMailEquals(MissingEICRMail::class, [
            [
                'emails' => [
                    'coastline.admin@blueflameheat.co.uk'
                ],
                'fixture' => 'missing_eicr_email.html'
            ]
        ]);
    }
}
