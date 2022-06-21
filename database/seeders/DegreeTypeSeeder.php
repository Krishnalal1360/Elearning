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
                [
                 'degree_name' => 'Madhyamik',
            	 'class_type_id'=> 10
            	],
            	[
                 'degree_name' => 'HS',
            	 'class_type_id'=> 12
            	],
            	[
                 'degree_name' => 'ITI',
            	 'class_type_id'=> 13
            	],
            	[
                 'degree_name' => 'Diploma',
            	 'class_type_id'=> 14
            	],
            	[
                 'degree_name' => 'Degree',
            	 'class_type_id'=> 15
            	],
            	[
                 'degree_name' => 'Degree',
            	 'class_type_id'=> 16
            	],
            	[
                 'degree_name' => 'Post Graduation',
            	 'class_type_id'=> 15
            	],
            	[
                 'degree_name' => 'Phd',
            	 'class_type_id'=> 15
            	],
            	[
                 'degree_name' => 'Others',
            	 'class_type_id'=> 17
            	]
            )
        );
    }
}
