<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateAdminUser extends Command
{
    protected $signature   = 'admin:create {--email=admin@restaurant.com} {--password=Admin@1234} {--name=Super Admin}';
    protected $description = 'Create or reset the super-admin account';

    public function handle(): void
    {
        // Ensure role exists
        Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        $email    = $this->option('email');
        $password = $this->option('password');
        $name     = $this->option('name');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'              => $name,
                'password'          => Hash::make($password),
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        if (! $user->hasRole('super-admin')) {
            $user->assignRole('super-admin');
        }

        $this->info("✓ Admin account ready:");
        $this->line("  Email:    {$email}");
        $this->line("  Password: {$password}");
        $this->line("  URL:      " . config('app.url') . "/admin");
    }
}
