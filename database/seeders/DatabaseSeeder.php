<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	\Eloquent::unguard();

        $tables = [
            'oauth_clients',
            'oauth_personal_access_clients',
            'class_types',
            'categorys',
            'contacts',
            'categorys',
            'degree_types',
            'site_payments',
            'site_payment_types',
            'site_settings',
            'trade_types',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table)
        {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
	        AuthApiSeeder::class,
            CategorySeeder::class,
            ClassTypeSeeder::class,
            ContactSeeder::class,
	        DegreeTypeSeeder::class,
            SitePaymentTypeSeeder::class,
            SitePaymentSeeder::class,
            SiteSettingSeeder::class,
            TradeTypeSeeder::class,
	    ]);

	    // $statepath = 'sql/state.sql';
     //    DB::unprepared(file_get_contents($statepath));

     //    $citypath = 'sql/city.sql';
     //    DB::unprepared(file_get_contents($citypath));

     //    $brandpath = 'sql/brand.sql';
     //    DB::unprepared(file_get_contents($brandpath));

     //    $brandtyperelationshippath = 'sql/brand_type_relationship.sql';
     //    DB::unprepared(file_get_contents($brandtyperelationshippath));

     //    $carmodelpath = 'sql/car_models.sql';
     //    DB::unprepared(file_get_contents($carmodelpath));

     //    $faqpath = 'sql/faq.sql';
     //    DB::unprepared(file_get_contents($faqpath));

	    \Eloquent::reguard();
    }
}
