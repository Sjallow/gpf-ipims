<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'superadmin',
                'description' => 'System-wide administration and security oversight.',
            ],
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Authorized system administration.',
            ],
            [
                'name' => 'Headquarters Command',
                'slug' => 'hq_command',
                'description' => 'Headquarters management and oversight.',
            ],
            [
                'name' => 'Department Head',
                'slug' => 'department_head',
                'description' => 'Management of an assigned department.',
            ],
            [
                'name' => 'Station Commander',
                'slug' => 'station_commander',
                'description' => 'Management of an assigned police station.',
            ],
            [
                'name' => 'Investigating Officer',
                'slug' => 'investigating_officer',
                'description' => 'Authorized criminal investigation activities.',
            ],
            [
                'name' => 'Police Officer',
                'slug' => 'officer',
                'description' => 'Authorized general operational activities.',
            ],
            [
                'name' => 'Reports Analyst',
                'slug' => 'reports_analyst',
                'description' => 'Authorized reporting and analytics.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                array_merge($role, ['is_system_role' => true])
            );
        }
    }
}
