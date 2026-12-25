<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdmin extends Command
{
    protected $signature = 'admin:create-super-admin';
    protected $description = 'Create a super_admin user interactively without storing credentials in code';

    public function handle(): int
    {
        $email = trim((string) $this->ask('Super admin email'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please enter a valid email address.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('A user with that email already exists.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Name', 'Platform Super Admin'));
        $password = (string) $this->secret('Password (min 12 chars)');
        $confirm = (string) $this->secret('Confirm password');

        if (strlen($password) < 12 || $password !== $confirm) {
            $this->error('Passwords must match and be at least 12 characters.');
            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'role' => 'super_admin',
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);

        $this->info("Super admin created for {$email}.");
        return self::SUCCESS;
    }
}