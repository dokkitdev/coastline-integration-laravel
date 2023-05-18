<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class CP12JobReparseTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestReparseTransactionsData()
    {
        return [
            ['common'],
        ];
    }

    /**
     * @dataProvider getTestReparseTransactionsData
     * @providedTestCase
     */
    public function testReparseTransactions()
    {
        config()->set('app.simpro_job_do', false);

        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }
}
