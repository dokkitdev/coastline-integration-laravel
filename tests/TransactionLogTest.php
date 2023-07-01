<?php

namespace App\Tests;

class TransactionLogTest extends TestCase
{
    protected $requiredOriginStates = [
        'transaction_logs',
    ];

    public function testDeleteOldTransactions()
    {
        $this->artisan('transactions:clear-old', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'delete_old_transactions__transaction_logs_state.json');
    }
}
