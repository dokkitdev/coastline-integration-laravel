<?php

namespace App\Tests;

use App\Mails\CP12AttachmentsMail;
use App\Mails\PostAuditAttachmentsEmail;
use App\Models\TransactionLog;
use App\Tests\Support\SimproTestTrait;

class SimproUpdatedTest extends TestCase
{
    use SimproTestTrait;

    public function testJobUpdatedSuccess()
    {
        $this->mockJobUpdatedSuccessRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('job_updated_webhook_success.json', $transactionLog);

        $this->assertMailEquals(CP12AttachmentsMail::class, [
            [
                'emails' => [
                    'customer.satisfactionsurvey@coastlinehousing.co.uk',
                    'ingest+coastline@tcwin.co.uk'
                ],
                'fixture' => 'cp12_attachments_email.html'
            ]
        ]);

        $this->assertMailEquals(PostAuditAttachmentsEmail::class, [
            [
                'emails' => [
                    'customer.satisfactionsurvey@coastlinehousing.co.uk',
                    'ingest+coastline@tcwin.co.uk'
                ],
                'fixture' => 'post_audit_attachment_1_email.html'
            ],
            [
                'emails' => [
                    'customer.satisfactionsurvey@coastlinehousing.co.uk',
                    'ingest+coastline@tcwin.co.uk'
                ],
                'fixture' => 'post_audit_attachment_2_email.html'
            ]
        ]);
    }
}
