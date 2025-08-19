<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class BudgetCodesTableAddCostCentre210 extends Migration
{
    public function up()
    {
        DB::table('budget_codes')->insert([
            [
                'code_id' => 210,
                'name' => 'Plumbing Installation',
                'work_stream' => 'Capital Heating',
                'external_id' => 'COSTCATEGORY-1064',
                'sandbox' => false,
            ]
        ]);
    }

    public function down()
    {
        DB::table('budget_codes')
            ->where('code_id', 210)
            ->delete();
    }
}
