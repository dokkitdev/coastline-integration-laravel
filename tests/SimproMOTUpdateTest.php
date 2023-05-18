<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproMOTUpdateTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestRetryTransactionsData()
    {
        return [
            ['common'],
        ];
    }

    /**
     * @dataProvider getTestRetryTransactionsData
     * @providedTestCase
     */
    public function testRetryTransactions()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }
}
