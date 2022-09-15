<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TradeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('trade_types')->insert(
            array(
                ['trade_name' => 'Electrical'],
            	['trade_name' => 'Electronics'],
            	['trade_name' => 'Mechanical'],
            	['trade_name' => 'Civil'],
            	['trade_name' => 'Computer Science'],
            	['trade_name' => 'Chemical'],
            	['trade_name' => 'Others']
            )
        );
    }
}
