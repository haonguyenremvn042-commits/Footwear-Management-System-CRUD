<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'      => 'Admin User',
                'password'  => bcrypt('password'),
                'role'      => 'admin',
                'status'    => 'active',
            ]
        );

        // Staff user
        User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name'      => 'Staff User',
                'password'  => bcrypt('password'),
                'role'      => 'staff',
                'status'    => 'active',
            ]
        );

        // Additional demo users
        User::factory()->count(3)->create([
            'role'   => 'staff',
            'status' => 'active',
        ]);
    }
}
