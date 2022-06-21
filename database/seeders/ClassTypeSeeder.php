<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('class_types')->insert(
            array(
                ['class_name' => 'Class-1'],
                ['class_name' => 'Class-2'],
                ['class_name' => 'Class-3'],
                ['class_name' => 'Class-4'],
                ['class_name' => 'Class-5'],
                ['class_name' => 'Class-6'],
                ['class_name' => 'Class-7'],
                ['class_name' => 'Class-8'],
                ['class_name' => 'Class-9'],
                ['class_name' => 'Class-10'],
                ['class_name' => 'Class-11'],
                ['class_name' => 'Class-12'],
                ['class_name' => 'ITI'],
                ['class_name' => 'Diploma'],
                ['class_name' => 'Engineering'],
                ['class_name' => 'Medical'],
                ['class_name' => 'Others']
            )
        );
    }
}
