<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=admin@wbs.com} {--name=Admin User} {--password=Admin@123456}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $name = $this->option('name');
        $password = $this->option('password');

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error("User with email {$email} already exists!");
            return 1;
        }

        // Create admin user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        $this->info('✓ Admin user created successfully!');
        $this->line('');
        $this->line('Login Credentials:');
        $this->line('─────────────────────────────');
        $this->line("Email:    <fg=cyan>{$email}</>");
        $this->line("Password: <fg=cyan>{$password}</>");
        $this->line('─────────────────────────────');
        $this->line('');
        $this->line('Admin Dashboard: http://localhost:3000/admin/login');

        return 0;
    }
}
