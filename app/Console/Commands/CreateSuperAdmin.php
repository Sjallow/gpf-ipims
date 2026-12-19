<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    protected $signature = 'gpf:create-superadmin';

    protected $description = 'Create the initial GPF-IPIMS Super Administrator account';

    public function handle(): int
    {
        // Prevent accidental creation of another initial SUPERADMIN.
        $existingSuperAdmin = User::whereHas('roles', function ($query) {
            $query->where('slug', 'superadmin');
        })->exists();

        if ($existingSuperAdmin) {
            $this->error('A SUPERADMIN account already exists.');

            return self::FAILURE;
        }

        $role = Role::where('slug', 'superadmin')->first();

        if (!$role) {
            $this->error('SUPERADMIN role not found. Run RoleSeeder first.');

            return self::FAILURE;
        }

        $name = trim($this->ask('Enter administrator full name'));
        $email = strtolower(trim($this->ask('Enter administrator email address')));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = $this->secret('Enter a strong password');

        if (!$password || strlen($password) < 12) {
            $this->error('Password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $confirmation = $this->secret('Confirm password');

        if (!hash_equals($password, $confirmation)) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($name, $email, $password, $role) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);

            $user->roles()->attach($role->id, [
                'assigned_by' => null,
                'assigned_at' => now(),
            ]);
        });

        $this->newLine();
        $this->info('SUPERADMIN account created successfully.');
        $this->line('Name: '.$name);
        $this->line('Email: '.$email);
        $this->warn('Keep the administrator credentials secure.');

        return self::SUCCESS;
    }
}
