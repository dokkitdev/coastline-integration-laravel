<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogsAddDataField extends Migration
{
    public function up()
    {
        Schema::table('update_logs', function (Blueprint $table) {
            $table->json('data')->nullable();
        });

        $this->changeEnum(['new', 'error', 'complete', 'ready']);
    }

    public function down()
    {
        Schema::table('update_logs', function (Blueprint $table) {
            $table->dropColumn('data');
        });

        $this->changeEnum(['new', 'error']);
    }

    protected function changeEnum($types)
    {
        DB::statement("ALTER TABLE update_logs DROP CONSTRAINT update_logs_handle_status_check");

        $result = join(', ', array_map(function($value) {
            return sprintf("'%s'::character varying", $value);
        }, $types));

        DB::statement("ALTER TABLE update_logs add CONSTRAINT update_logs_handle_status_check CHECK ((handle_status)::text = ANY ((ARRAY[$result])::text[]))");
    }
}
