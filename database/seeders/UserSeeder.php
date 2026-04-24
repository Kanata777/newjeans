<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin NewJeans',
            'email' => 'admin@newjeans.com',
            'password' => Hash::make('admin123'),
            'is_admin' => 1,
        ]);

        // User biasa
        User::create([
            'name' => 'Bunnies',
            'email' => 'user@newjeans.com',
            'password' => Hash::make('user123'),
            'is_admin' => 0,
        ]);
    }
}
