<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DegreeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('degree_types')->insert(
            array(
                ['degree_name' => 'Madhyamik'],
            	['degree_name' => 'HS'],
            	['degree_name' => 'ITI'],
            	['degree_name' => 'Diploma'],
            	['degree_name' => 'Degree'],
            	['degree_name' => 'Post Graduation'],
            	['degree_name' => 'Phd'],
            	['degree_name' => 'Others']
            )
        );
    }
}
