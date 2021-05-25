<?php

namespace App\Tests;

use App\Models\UpdateLog;
use App\Tests\Support\SimproTestTrait;

class UpdateLogTest extends TestCase
{
    use SimproTestTrait;

    public function testCP12AttachmentsSaving()
    {
        $this->artisan('transactions:save-to-update-log cp12_attachments', [])->assertExitCode(0);

        $updateLogs = UpdateLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('cp12_attachments_saving.json', $updateLogs);
    }
}
