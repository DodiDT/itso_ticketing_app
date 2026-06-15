<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@ticketing.local',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'is_active' => true,
            'preferences' => json_encode([
                'email_notifications' => true,
                'desktop_notifications' => true,
                'auto_refresh' => true,
            ]),
        ]);

        // Agent users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@ticketing.local',
            'username' => 'john',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@ticketing.local',
            'username' => 'jane',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@ticketing.local',
            'username' => 'bob',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // Inactive user (for testing)
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@ticketing.local',
            'username' => 'inactive',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'is_active' => false,
        ]);
    }
}
