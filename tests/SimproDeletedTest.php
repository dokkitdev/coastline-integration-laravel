<?php

namespace App\Tests;

use App\Tests\Support\MockHttpRequestServiceTrait;

class SimproDeletedTest extends TestCase
{
    use MockHttpRequestServiceTrait;

    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function getTestJobDeletedData()
    {
        return [
            ['common']
        ];
    }

    /**
     * @dataProvider getTestJobDeletedData
     * @providedTestCase
     */
    public function testJobDeletedSuccess()
    {
        $this->mockHttpRequestService($this->getJsonFixture('requests_chain.json'));

        $this->artisan('simpro:handle', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'transaction_logs_state.json');
    }
}
