<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateBudgetCodes extends Migration
{
    public function up()
    {
        DB::table('budget_codes')
            ->whereIn('code_id', [174, 176])
            ->update(['external_id' => 'COSTCATEGORY-1066']);
    }

    public function down()
    {
    }
}
