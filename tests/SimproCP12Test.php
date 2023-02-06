<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproCP12Test extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestCp12Data()
    {
        return [
            ['test_case' => 'job_updated'],
            ['test_case' => 'job_updated__no_test'],
        ];
    }

    /** @dataProvider getTestCp12Data */
    public function testCp12($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);
    }

    public function testJobUpdatedWithoutJob()
    {
        $this->loadTestDump('job_updated__without_job/dump.sql');

        $this->mockHttpRequestService($this->getJsonFixture('job_updated__without_job/requests_chain.json'));

        config()->set('app.cp12_job_do', false);
        config()->set('app.simpro_job_do', false);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'job_updated__without_job/transaction_logs_state.json', $this->originTransactionLogsState);
    }
}
