<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run() {
        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@visoulgive.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
    }
}