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
                'name' => 'HRM Manager',
                'slug' => 'hrm_manager',
                'description' => 'Manages personnel records and HRM documents.',
            ],
            [
                'name' => 'HRM Officer',
                'slug' => 'hrm_officer',
                'description' => 'Maintains assigned personnel records and documents.',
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
                'name' => 'Officer in Charge',
                'slug' => 'oic',
                'description' => 'Reviews completed investigation files and records supervisory decisions.',
            ],
            [
                'name' => 'CID Officer',
                'slug' => 'cid_officer',
                'description' => 'Registers CID cases and records statements within assigned cases.',
            ],
            [
                'name' => 'CID Senior Officer',
                'slug' => 'cid_senior_officer',
                'description' => 'Reviews CID cases and statements and forwards cases for Commissioner recommendation.',
            ],
            [
                'name' => 'Commissioner',
                'slug' => 'commissioner',
                'description' => 'Provides final recommendations on cases forwarded for review.',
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
            [
                'name' => 'Charge Office Officer',
                'slug' => 'charge_office_officer',
                'description' => 'Registers and maintains charge office occurrence records.',
            ],
            [
                'name' => 'Traffic Officer',
                'slug' => 'traffic_officer',
                'description' => 'Maintains assigned traffic management records.',
            ],
            [
                'name' => 'Evidence Officer',
                'slug' => 'evidence_officer',
                'description' => 'Registers and manages digital evidence.',
            ],
            [
                'name' => 'Operations Officer',
                'slug' => 'operations_officer',
                'description' => 'Maintains assigned operational records.',
            ],
            [
                'name' => 'AIG Operations',
                'slug' => 'aig_operations',
                'description' => 'Approves event applications referred by the Commissioner of Operations.',
            ],
            [
                'name' => 'Operations Officer Clerk',
                'slug' => 'operations_officer_clerk',
                'description' => 'Processes approved event applications and issues permits.',
            ],
            [
                'name' => 'PIU Commander',
                'slug' => 'piu_commander',
                'description' => 'Commands the Police Intervention Unit headquarters and units.',
            ],
            [
                'name' => 'PIU Clerk',
                'slug' => 'piu_clerk',
                'description' => 'Maintains PIU headquarters clerk office records.',
            ],
            [
                'name' => 'PIU Officer',
                'slug' => 'piu_officer',
                'description' => 'Operates within assigned Police Intervention Unit areas.',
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
