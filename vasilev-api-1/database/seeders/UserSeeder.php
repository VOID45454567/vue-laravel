<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'first_name' => 'test',
            'last_name' => 'test_lastname',
            'mid_name' => 'test_midname',
            'email' => 'test@email.com',
            'role' => 'USER',
            'password' => '123456789',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
