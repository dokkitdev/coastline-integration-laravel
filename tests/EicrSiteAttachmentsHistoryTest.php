<?php

namespace App\Tests;

use App\Mails\EICRAttachmentsMail;
use App\Models\EicrSiteAttachmentsHistory;
use App\Tests\Support\SimproTestTrait;

class EicrSiteAttachmentsHistoryTest extends TestCase
{
    use SimproTestTrait;

    public function testEICRSiteAttachmentsHistory()
    {
        $this->mockEicrSiteAttachmentsHistory();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $histroies = EicrSiteAttachmentsHistory::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('eicr_site_attachments_history.json', $histroies);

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
}
