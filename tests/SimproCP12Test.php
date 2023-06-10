<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproCP12Test extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestCp12Data()
    {
        return [
            ['job_updated'],
            ['job_updated__no_test'],
            ['job_updated__no_asset_service_levels']
        ];
    }

    /**
     * @dataProvider getTestCp12Data
     * @providedTestCase
     */
    public function testCp12()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }

    /** @testCase job_updated__without_job */
    public function testJobUpdatedWithoutJob()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        config()->set('app.cp12_job_do', false);
        config()->set('app.simpro_job_do', false);

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }
}
