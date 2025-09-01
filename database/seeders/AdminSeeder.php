<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


public function run(): void
{
    DB::table('admin')->insert([
        'role' => 'Super Admin',
        'name'=>'Admin',
        'username'=>'admin',
        'email' => 'admin@example.com',
        'mobile'=>'9812415353',
        'password' => Hash::make('admin123'), // use bcrypt
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

}
