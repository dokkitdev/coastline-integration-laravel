<?php

use Illuminate\Database\Migrations\Migration;

class AddBudgetCodes extends Migration
{
    public function up()
    {
        DB::table('budget_codes')->insert([
            [
                'code_id' => 204,
                'name' => 'Responsive Repair',
                'work_stream' => 'Responsive Repair',
                'external_id' => 'COSTCATEGORY-1001',
                'sandbox' => false
            ],
            [
                'code_id' => 206,
                'name' => 'Capital Heating',
                'work_stream' => 'Capital Heating',
                'external_id' => 'COSTCATEGORY-1064',
                'sandbox' => false
            ]
        ]);
    }

    public function down()
    {
    }
}
