<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use RonasIT\Support\Traits\MigrationTrait;

class AddDefaultUser extends Migration
{
    use MigrationTrait;

    public function up()
    {
        if (config('app.env') != 'testing') {
            User::create([
                'name'     => 'admin',
                'email'    => 'admin@example.com',
                'password' => bcrypt('#$!1237ioJ'),
                'role_id'  => '1'
            ]);
        }
    }

    public function down()
    {
        if (config('app.env') != 'testing') {
            User::where('email', 'admin@example.com')->delete();
        }
    }
}