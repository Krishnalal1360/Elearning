<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitePaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('payment_methods')->insert(
            array(
                [
                 'name' => 'Razor Pay',
                 'is_active'=> 1,
                ],
            )
        );
        // Insert some stuff
        DB::table('site_payments')->insert(
            array(
                [
                 'pmid' => '1',
                 'key'=> 'public_key_test',
                 'value'=> 'rzp_test_7jh7xVeFYorTkB',
                ],
                [
                 'pmid' => '1',
                 'key'=> 'secret_key_test',
                 'value'=> 't30SlqkCZK81aNlS7S1X7Qzm',
                ],
                [
                 'pmid' => '1',
                 'key'=> 'public_key_live',
                 'value'=> 'rzp_live_VLJ99GCP2AKWOQ',
                ],
            )
        );
    }
}
