<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset-password {--email=admin@wbs.com} {--password=Admin@123456}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset admin password';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email');
        $password = $this->option('password');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email {$email} not found!");
            return 1;
        }

        $user->update([
            'password' => Hash::make($password),
        ]);

        $this->info('✓ Password reset successfully!');
        $this->line('');
        $this->line('Login Credentials:');
        $this->line('─────────────────────────────');
        $this->line("Email:    <fg=cyan>{$email}</>");
        $this->line("Password: <fg=cyan>{$password}</>");
        $this->line('─────────────────────────────');
        $this->line('');
        $this->line('Admin Login: http://localhost:3000/admin/login');

        return 0;
    }
}
