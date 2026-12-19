<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [
            'superadmin' => '*',

            'admin' => [
                'users.view',
                'users.create',
                'users.edit',
                'users.suspend',
                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.assign',
                'departments.view',
                'departments.create',
                'departments.update',
                'stations.view',
                'stations.create',
                'stations.update',
                'audit_logs.view',
            ],

            'hq_command' => [
                'departments.view',
                'stations.view',
                'reports.view',
                'reports.generate',
                'reports.export',
            ],

            'department_head' => [
                'departments.view',
                'stations.view',
                'cases.view',
                'reports.view',
                'reports.generate',
            ],

            'station_commander' => [
                'stations.view',
                'cases.view',
                'cases.assign',
                'traffic.view',
                'traffic.create',
                'traffic.update',
                'reports.view',
                'reports.generate',
            ],

            'investigating_officer' => [
                'cases.view',
                'cases.create',
                'cases.update',
                'evidence.view',
                'evidence.create',
                'evidence.update',
            ],

            'officer' => [
                'stations.view',
                'traffic.view',
                'traffic.create',
            ],

            'reports_analyst' => [
                'reports.view',
                'reports.generate',
                'reports.export',
            ],
        ];

        foreach ($assignments as $roleSlug => $permissionSlugs) {
            $role = Role::where('slug', $roleSlug)->firstOrFail();

            if ($permissionSlugs === '*') {
                $role->permissions()->sync(
                    Permission::pluck('id')->all()
                );

                continue;
            }

            $permissionIds = Permission::whereIn(
                'slug',
                $permissionSlugs
            )->pluck('id')->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}
