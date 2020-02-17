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

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('cp_12_job_updated.json', $transactionLog);

        $this->assertEquals(true, config('app.cp12_job_do'));
        $this->assertEquals(true, config('app.simpro_job_do'));
    }

    public function testJobUpdatedWithoutJob()
    {
        $this->mockCP12JobUpdatedWithoutJobRequests();

        config()->set('app.cp12_job_do', false);
        config()->set('app.simpro_job_do', false);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $transactionLog = TransactionLog::orderBy('id')->get()->toArray();

        $this->assertEqualsFixture('cp_12_job_updated_without_job.json', $transactionLog);

        $this->assertEquals(false, config('app.cp12_job_do'));
        $this->assertEquals(false, config('app.simpro_job_do'));
    }
}
