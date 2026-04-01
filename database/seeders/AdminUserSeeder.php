<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'WBS Administrator',
            'email'     => 'admin@wbs.com',
            'password'  => Hash::make('Admin@WBS2026'),
            'role'      => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'      => 'WBS Staff',
            'email'     => 'staff@wbs.com',
            'password'  => Hash::make('Staff@WBS2026'),
            'role'      => 'staff',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
