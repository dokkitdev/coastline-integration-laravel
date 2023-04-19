<?php

namespace App\Tests;

class TransactionLogTest extends TestCase
{
    protected $originTransactionLogsState;

    protected $autoLoadOriginTableState = [
        'transaction_logs' => 'originTransactionLogsState'
    ];

    public function testDeleteOldTransactions()
    {
        $this->artisan('transactions:clear-old', [])->assertExitCode(0);

        $this->assertChangesEqualsFixture('transaction_logs', 'delete_old_transactions__transaction_logs_state.json', $this->originTransactionLogsState);
    }
}
