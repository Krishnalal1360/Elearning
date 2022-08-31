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
                    'slug' => 'live'
                ],
            	[ 
                    'name' => 'Live + Video',
                    'slug' => 'live_video' 
                ],
            	[ 
                    'name' => 'Video',
                    'slug' => 'video'
                ],
            )
        );
    }
}
