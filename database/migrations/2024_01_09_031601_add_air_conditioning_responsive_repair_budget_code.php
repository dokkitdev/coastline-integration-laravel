<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddAirConditioningResponsiveRepairBudgetCode extends Migration
{
    public function up()
    {
        DB::table('budget_codes')->insert([
            [
                'code_id' => 203,
                'name' => 'Air conditioning responsive repair',
                'work_stream' => 'Responsive Repair',
                'external_id' => 'COSTCATEGORY-BLF053',
                'sandbox' => false,
            ]
        ]);
    }

    public function down()
    {
        DB::table('budget_codes')
            ->where('code_id', '203')
            ->delete();
    }
}
