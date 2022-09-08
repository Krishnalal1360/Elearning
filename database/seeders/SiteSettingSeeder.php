<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('site_settings')->insert([
            'name'=>'2 Factor',
            'key'=>'API Key',
            'slug'=>'2_factor_api_key',
            'value'=>'f36fa444-09b3-11ed-9c12-0200cd936042',

        ],
        );
    }
}
