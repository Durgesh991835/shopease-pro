<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrator', 'slug' => 'admin']
        );
        
        $userRole = Role::firstOrCreate(
            ['slug' => 'user'],
            ['name' => 'User', 'slug' => 'user']
        );
        
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@shopease.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'phone' => '1234567890',
                'address' => 'Admin Address',
                'role_id' => $adminRole->id
            ]
        );
        
        // Create regular user
        User::updateOrCreate(
            ['email' => 'user@shopease.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'phone' => '9876543210',
                'address' => 'User Address',
                'role_id' => $userRole->id
            ]
        );
    }
}