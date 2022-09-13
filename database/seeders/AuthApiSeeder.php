<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use URL;


class AuthApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('oauth_clients')->insert([
	            'user_id'=>'',
	            'name'=>'Perpetuity Personal Access Client',
	            'secret'=>'A7aNvB1IA4KeVmhODVMKUUwhbmH3BNVsp6xi0x3o',
	            'provider'=>'',
	            'redirect'=>url(''),
	            'personal_access_client'=>1,
	            'password_client'=>0,
	            'revoked'=>0,
	            'created_at'=>now(),
	            'updated_at'=>now(),
        	],
        	[
	            'user_id'=>'',
	            'name'=>'Perpetuity Password Grant Client',
	            'secret'=>'g48iOMF4dQFC2W4QQjVokwYE5lB133IgsurC938t',
	            'provider'=>'users',
	            'redirect'=>url(''),
	            'personal_access_client'=>0,
	            'password_client'=>1,
	            'revoked'=>0,
	            'created_at'=>now(),
	            'updated_at'=>now(),
        	],
        );
        DB::table('oauth_personal_access_clients')->insert([
	            'client_id'=>1,
	            'created_at'=>now(),
	            'updated_at'=>now(),
        	],
        );
    }
}
