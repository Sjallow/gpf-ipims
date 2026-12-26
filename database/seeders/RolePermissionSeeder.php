<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [
            'superadmin' => '*',

            'admin' => [
                'dashboard.view',
                'users.view',
                'users.create',
                'users.edit',
                'users.suspend',
                'users.delete',
                'roles.view',
                'roles.create',
                'roles.edit',
                'roles.assign',
                'roles.delete',
                'departments.view',
                'departments.create',
                'departments.update',
                'hrm.view',
                'hrm.create',
                'hrm.update',
                'hrm.delete',
                'hrm.documents.view',
                'hrm.documents.upload',
                'hrm.documents.delete',
                'hrm.manage',
                'regions.view',
                'regions.create',
                'regions.update',
                'regions.delete',
                'divisions.view',
                'divisions.create',
                'divisions.update',
                'divisions.delete',
                'stations.view',
                'stations.create',
                'stations.update',
                'stations.delete',
                'police_posts.view',
                'police_posts.create',
                'police_posts.update',
                'police_posts.delete',
                'charge_office.view',
                'charge_office.create',
                'charge_office.update',
                'charge_office.delete',
                'cases.view',
                'cases.review',
                'cases.recommend',
                'cases.delete',
                'statements.update',
                'statements.delete',
                'traffic.view',
                'traffic.create',
                'traffic.update',
                'traffic.delete',
                'evidence.view',
                'evidence.create',
                'evidence.update',
                'evidence.delete',
                'operations.view',
                'operations.create',
                'operations.update',
                'operations.manage',
                'operations.delete',
                'reports.view',
                'reports.generate',
                'reports.export',
                'piu.view',
                'piu.dashboard.view',
                'piu.clerk.view',
                'piu.acu.view',
                'piu.tsu.view',
                'piu.base.view',
                'piu.medic_center.view',
                'piu.armory.view',
                'piu.logistic_store.view',
                'audit_logs.view',
            ],

            'hq_command' => [
                'dashboard.view',
                'departments.view',
                'stations.view',
                'charge_office.view',
                'traffic.view',
                'evidence.view',
                'operations.view',
                'cases.view',
                'cases.review',
                'cases.recommend',
                'piu.view',
                'piu.dashboard.view',
                'piu.clerk.view',
                'piu.acu.view',
                'piu.tsu.view',
                'piu.base.view',
                'piu.medic_center.view',
                'piu.armory.view',
                'piu.logistic_store.view',
                'reports.view',
                'reports.generate',
                'reports.export',
            ],

            'department_head' => [
                'dashboard.view',
                'departments.view',
                'stations.view',
                'cases.view',
                'cases.review',
                'reports.view',
                'reports.generate',
            ],

            'station_commander' => [
                'dashboard.view',
                'stations.view',
                'charge_office.view',
                'charge_office.create',
                'cases.view',
                'cases.assign',
                'cases.review',
                'traffic.view',
                'traffic.create',
                'traffic.update',
                'reports.view',
                'reports.generate',
            ],

            'investigating_officer' => [
                'dashboard.view',
                'cases.view',
                'cases.create',
                'cases.update',
                'statements.view',
                'statements.witness.create',
                'statements.voluntary.create',
                'statements.cautionary.create',
                'evidence.view',
                'evidence.create',
                'evidence.update',
            ],

            'cid_officer' => [
                'dashboard.view',
                'cases.view',
                'cases.create',
                'cases.update',
                'statements.view',
                'statements.witness.create',
                'statements.voluntary.create',
                'statements.cautionary.create',
            ],

            'cid_senior_officer' => [
                'dashboard.view',
                'cases.view',
                'cases.review',
                'cases.forward',
                'statements.view',
            ],

            'commissioner' => [
                'dashboard.view',
                'cases.view',
                'cases.recommend',
                'cases.return',
                'statements.view',
                'operations.view',
                'operations.review',
            ],

            'officer' => [
                'dashboard.view',
                'stations.view',
                'charge_office.view',
                'traffic.view',
                'traffic.create',
            ],

            'reports_analyst' => [
                'dashboard.view',
                'reports.view',
                'reports.generate',
                'reports.export',
            ],

            'charge_office_officer' => [
                'dashboard.view',
                'stations.view',
                'charge_office.view',
                'charge_office.create',
                'charge_office.update',
            ],

            'traffic_officer' => [
                'dashboard.view',
                'traffic.view',
                'traffic.create',
                'traffic.update',
            ],

            'evidence_officer' => [
                'dashboard.view',
                'evidence.view',
                'evidence.create',
                'evidence.update',
            ],

            'operations_officer' => [
                'dashboard.view',
                'operations.view',
                'operations.create',
                'operations.update',
                'operations.manage',
            ],

            'aig_operations' => [
                'dashboard.view',
                'operations.view',
                'operations.approve',
            ],

            'operations_officer_clerk' => [
                'dashboard.view',
                'operations.view',
                'operations.clerk',
            ],

            'piu_commander' => [
                'dashboard.view',
                'piu.view',
                'piu.dashboard.view',
                'piu.clerk.view',
                'piu.acu.view',
                'piu.tsu.view',
                'piu.base.view',
                'piu.medic_center.view',
                'piu.armory.view',
                'piu.logistic_store.view',
                'piu.manage',
            ],

            'piu_clerk' => [
                'dashboard.view',
                'piu.view',
                'piu.clerk.view',
            ],

            'piu_officer' => [
                'dashboard.view',
                'piu.view',
                'piu.acu.view',
                'piu.tsu.view',
                'piu.base.view',
                'piu.medic_center.view',
                'piu.armory.view',
                'piu.logistic_store.view',
            ],
            'hrm_manager' => [
                'dashboard.view',
                'hrm.view',
                'hrm.create',
                'hrm.update',
                'hrm.delete',
                'hrm.documents.view',
                'hrm.documents.upload',
                'hrm.documents.delete',
                'hrm.manage',
            ],

            'hrm_officer' => [
                'hrm.view',
                'hrm.create',
                'hrm.update',
                'hrm.documents.view',
                'hrm.documents.upload',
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
