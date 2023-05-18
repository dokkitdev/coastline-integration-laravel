<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproCreatedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestJobCreatedData()
    {
        return [
            ['job_authorized'],
            ['job_not_authorized__retry'],
            ['job_not_authorized__type_project__under_500'],
            ['job_not_authorized__type_project__over_500'],
        ];
    }

    /**
     * @dataProvider getTestJobCreatedData
     * @providedTestCase
     */
    public function testJobCreated()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }

    /**
     * @testCase uprn_not_found
     */
    public function testJobCreatedUprnNotFound()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');

        $this->assertMultipleMailsEquals($this->getJsonFixture('mails.json'));
    }
}
