<?php

namespace Database\Seeders;

use DB;
use Hash;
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
            'name' => '',
            'surname' => '',
            'midname' => '',
            'login' => '',
            'password' => Hash::make('123456789'),
            'role_id' => 1,
        ]);
    }
}
