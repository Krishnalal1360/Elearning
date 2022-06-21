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
                [
                 'trade_name' => 'Electrical',
            	 'class_type_id'=> 13,
            	 'degree_type_id'=> 3
            	],
            	[
                 'trade_name' => 'Electrical',
            	 'class_type_id'=> 14,
            	 'degree_type_id'=> 4
            	],
            	[
                 'trade_name' => 'Electrical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Electrical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Electrical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Electronis',
            	 'class_type_id'=> 13,
            	 'degree_type_id'=> 3
            	],
            	[
                 'trade_name' => 'Electronis',
            	 'class_type_id'=> 14,
            	 'degree_type_id'=> 4
            	],
            	[
                 'trade_name' => 'Electronis',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Electronis',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Electronis',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Mechanical',
            	 'class_type_id'=> 13,
            	 'degree_type_id'=> 3
            	],
            	[
                 'trade_name' => 'Mechanical',
            	 'class_type_id'=> 14,
            	 'degree_type_id'=> 4
            	],
            	[
                 'trade_name' => 'Mechanical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Mechanical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Mechanical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Civil',
            	 'class_type_id'=> 14,
            	 'degree_type_id'=> 4
            	],
            	[
                 'trade_name' => 'Civil',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Civil',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Civil',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Computer Science',
            	 'class_type_id'=> 13,
            	 'degree_type_id'=> 3
            	],
            	[
                 'trade_name' => 'Computer Science',
            	 'class_type_id'=> 14,
            	 'degree_type_id'=> 4
            	],
            	[
                 'trade_name' => 'Computer Science',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Computer Science',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Computer Science',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Chemical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 5
            	],
            	[
                 'trade_name' => 'Chemical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 7
            	],
            	[
                 'trade_name' => 'Chemical',
            	 'class_type_id'=> 15,
            	 'degree_type_id'=> 8
            	],
            	[
                 'trade_name' => 'Others',
            	 'class_type_id'=> 17,
            	 'degree_type_id'=> 9
            	]
            )
        );
    }
}
