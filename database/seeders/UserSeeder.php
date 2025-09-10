<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            ['username' => 'owner', 'password' => bcrypt('password'),'role' => 'owner', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'kasir1', 'password' => bcrypt('password'),'role' => 'kasir', 'created_at' => now(), 'updated_at' => now()],
            ['username' => 'kasir2', 'password' => bcrypt('password'),'role' => 'kasir', 'created_at' => now(), 'updated_at' => now()],
    ]);
    }
}
