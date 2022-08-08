<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Insert some stuff
        DB::table('contacts')->insert(
            array(
                [
                    'name' => 'Address',
                    'slug' => 'address',
                    'value' => 'Eazy Electrical & Sahaj Path Education 133 Khamarpara Bakultala Lane Near Duttapukur Par Po-Bansberia Dist-Hooghly Ps-Chinsurah',
                ],
            	[
                    'name' => 'Phone',
                    'slug' => 'phone',
                    'value' => '+91 8335067725, +91 8910918936',
                ],
            	[
                    'name' => 'Email',
                    'slug' => 'email',
                    'value' => 'electricaleazy@gmail.com director@eazyelectrical.in',
                ]
            )
        );
    }
}
