<?php

namespace App\Tests;

use App\Mails\CP12AttachmentsMail;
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
    }
}
