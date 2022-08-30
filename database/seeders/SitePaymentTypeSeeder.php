<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitePaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('site_payment_types')->insert(
            array(
                [
                 'name' => 'Live',
            	 'monthly'=> 50,
            	 'half_yearly'=> 250,
            	 'annual'=> 500
            	],
            	[
                 'name' => 'Live + Video',
            	 'monthly'=> 100,
            	 'half_yearly'=> 500,
            	 'annual'=> 1000
            	],
            	[
                 'name' => 'Video',
            	 'monthly'=> 50,
            	 'half_yearly'=> 250,
            	 'annual'=> 500
            	],
            )
        );
    }
}
