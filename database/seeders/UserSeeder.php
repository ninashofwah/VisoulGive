<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'Super Admin VisoulGive',
        'email' => 'admin@visoulgive.com',
        'password' => bcrypt('admin123'),
        'role' => 'admin',
    ]);
}
}
