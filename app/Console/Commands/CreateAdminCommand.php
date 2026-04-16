<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\User;

#[Signature('app:create-admin')]
#[Description('Create an admin user')]
class CreateAdminCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Delete existing user if exists
        $existingUser = User::where('email', 'kaziwbs@gmail.com')->first();
        if ($existingUser) {
            $existingUser->delete();
        }

        // Create new admin user with proper role
        $user = User::create([
            'name' => 'WBS Admin',
            'email' => 'kaziwbs@gmail.com',
            'password' => bcrypt('admin123'),
            'email_verified_at' => now(),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->info('Admin user created successfully!');
        $this->info('Email: kaziwbs@gmail.com');
        $this->info('Password: admin123');
        $this->info('Role: admin');
        $this->info('Active: true');
        
        return 0;
    }
}
