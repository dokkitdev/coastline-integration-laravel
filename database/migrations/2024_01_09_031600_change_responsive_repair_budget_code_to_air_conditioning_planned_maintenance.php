<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ChangeResponsiveRepairBudgetCodeToAirConditioningPlannedMaintenance extends Migration
{
    public function up()
    {
        DB::table('budget_codes')
            ->where('code_id', 204)
            ->update([
                'name' => 'Air conditioning planned maintenance',
                'work_stream' => 'Office Other Maintenance',
                'external_id' => 'COSTCATEGORY-BLF052',
            ]);
    }

    public function down()
    {
        DB::table('budget_codes')
            ->where('code_id', 204)
            ->update([
                'name' => 'Responsive Repair',
                'work_stream' => 'Responsive Repair',
                'external_id' => 'COSTCATEGORY-1001',
            ]);
    }
}
