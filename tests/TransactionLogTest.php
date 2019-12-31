<?php

namespace App\Tests;

use App\Models\TransactionLog;

class TransactionLogTest extends TestCase
{
    public function testDeleteOldTransactions()
    {
        $this->artisan('transactions:clear-old', [])->assertExitCode(0);

        $transactionLog = TransactionLog::all()->toArray();

        $this->assertEqualsFixture('clear_old_transactions.json', $transactionLog);
    }
}
