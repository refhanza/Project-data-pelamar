<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SetupHRSystem extends Command
{
    protected $signature = 'hr:setup {--fresh : Drop all tables and recreate}';
    protected $description = 'Setup HR Management System with initial data';

    public function handle()
    {
        $this->info('Setting up HR Management System...');

        if ($this->option('fresh')) {
            $this->warn('This will drop all existing data!');
            if ($this->confirm('Are you sure you want to continue?')) {
                Artisan::call('migrate:fresh');
                $this->info('Database reset completed.');
            } else {
                $this->info('Setup cancelled.');
                return;
            }
        } else {
            Artisan::call('migrate');
            $this->info('Migrations completed.');
        }

        // Run seeders
        Artisan::call('db:seed');
        $this->info('Database seeded.');

        // Create default admin if not exists
        $admin = User::where('email', 'admin@hrmanagement.com')->first();
        if (!$admin) {
            User::create([
                'name' => 'System Admin',
                'email' => 'admin@hrmanagement.com',
                'password' => Hash::make('admin123'),
                'phone' => '081234567890',
                'role' => 'admin',
            ]);
            $this->info('Default admin created: admin@hrmanagement.com / admin123');
        }

        $this->info('HR Management System setup completed!');
        $this->line('');
        $this->line('Login credentials:');
        $this->line('Admin: admin@hrmanagement.com / password');
        $this->line('User 1: john@example.com / password');
        $this->line('User 2: jane@example.com / password');
    }
}
