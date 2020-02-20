<?php

use Illuminate\Database\Migrations\Migration;

class UpdateBudgetCode extends Migration
{
    public function up()
    {
        DB::table('budget_codes')
            ->where(['code_id' => 191, 'sandbox' => true])
            ->update(['external_id' => 'COSTCATEGORY-1810']);
    }

    public function down()
    {
    }
}
