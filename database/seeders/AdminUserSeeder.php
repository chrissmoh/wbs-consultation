<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wbs.com'],
            [
                'name'              => 'WBS Administrator',
                'password'          => Hash::make('Admin@WBS2026'),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@wbs.com'],
            [
                'name'              => 'WBS Staff',
                'password'          => Hash::make('Staff@WBS2026'),
                'role'              => 'staff',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
