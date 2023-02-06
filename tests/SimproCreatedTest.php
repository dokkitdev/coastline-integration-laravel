<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproCreatedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function getTestJobCreatedData()
    {
        return [
            ['test_case' => 'job_authorized'],
            ['test_case' => 'job_not_authorized__retry'],
            ['test_case' => 'job_not_authorized__type_project__under_500'],
            ['test_case' => 'job_not_authorized__type_project__over_500'],
        ];
    }

    /** @dataProvider getTestJobCreatedData */
    public function testJobCreated($testCase)
    {
        $this->loadTestDump("{$testCase}/dump.sql");

        $this->mockHttpRequestService($this->getJsonFixture("{$testCase}/requests_chain.json"));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', "{$testCase}/transaction_logs_state.json", $this->originTransactionLogsState);
    }
}
