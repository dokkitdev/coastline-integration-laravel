<?php

namespace App\Tests;

use App\Models\TransactionLog;
use App\Tests\Support\SimproCP12TestTrait;

class SimproCP12Test extends TestCase
{
    use SimproCP12TestTrait;

    public function testJobUpdated()
    {
        $this->mockCP12JobUpdatedRequests();

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        //$transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        //$this->assertEqualsFixture('cp_12_job_updated.json', $transactionLog);
    }
}
