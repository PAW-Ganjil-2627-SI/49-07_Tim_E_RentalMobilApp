<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Rental',
            'username' => 'admin',
            'email' => 'admin@rental.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff Petugas',
            'username' => 'petugas',
            'email' => 'petugas@rental.com',
            'password' => Hash::make('123456'),
            'role' => 'petugas',
        ]);
    }
}