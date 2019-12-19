<?php 

use Illuminate\Database\Seeder;
use App\Models;

class SimproWebhookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return  void
     */
    public function run()
    {
        factory(App\Models\SimproWebhook::class)->create([]);

    }
}
