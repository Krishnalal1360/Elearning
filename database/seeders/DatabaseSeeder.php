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
            'class_types',
            'degree_types',
            'trade_types',
            'site_payment_types',
            'contacts',
            'categorys',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table)
        {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
	        ClassTypeSeeder::class,
	        DegreeTypeSeeder::class,
            TradeTypeSeeder::class,
            SitePaymentTypeSeeder::class,
            ContactSeeder::class,
            CategorySeeder::class,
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
