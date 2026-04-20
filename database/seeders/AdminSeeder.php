<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@dental.com'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        $receptionist = User::firstOrCreate(
            ['email' => 'receptionist@dental.com'],
            [
                'name'              => 'Sarah Johnson',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $receptionist->assignRole('receptionist');

        $accountant = User::firstOrCreate(
            ['email' => 'accountant@dental.com'],
            [
                'name'              => 'Mark Finance',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $accountant->assignRole('accountant');
    }
}
