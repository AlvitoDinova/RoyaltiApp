<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed default Admin & Operational User accounts without touching existing data.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@royalti.app'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@royalti.app'],
            [
                'name'     => 'Operational User',
                'password' => Hash::make('password123'),
                'role'     => 'user',
                'status'   => 'active',
            ]
        );
    }
}
