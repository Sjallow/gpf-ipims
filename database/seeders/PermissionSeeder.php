<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],

            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'module' => 'users'],
            ['name' => 'Suspend Users', 'slug' => 'users.suspend', 'module' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'module' => 'users'],

            // Role Management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'module' => 'roles'],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'module' => 'roles'],
            ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'module' => 'roles'],
            ['name' => 'Assign Roles', 'slug' => 'roles.assign', 'module' => 'roles'],
            ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'module' => 'roles'],

            // Department Management
            ['name' => 'View Departments', 'slug' => 'departments.view', 'module' => 'departments'],
            ['name' => 'Create Departments', 'slug' => 'departments.create', 'module' => 'departments'],
            ['name' => 'Update Departments', 'slug' => 'departments.update', 'module' => 'departments'],
            ['name' => 'Delete Departments', 'slug' => 'departments.delete', 'module' => 'departments'],

            // Human Resource Management
            ['name' => 'View Personnel', 'slug' => 'hrm.view', 'module' => 'hrm'],
            ['name' => 'Create Personnel', 'slug' => 'hrm.create', 'module' => 'hrm'],
            ['name' => 'Update Personnel', 'slug' => 'hrm.update', 'module' => 'hrm'],
            ['name' => 'Delete Personnel', 'slug' => 'hrm.delete', 'module' => 'hrm'],
            ['name' => 'View Personnel Documents', 'slug' => 'hrm.documents.view', 'module' => 'hrm'],
            ['name' => 'Upload Personnel Documents', 'slug' => 'hrm.documents.upload', 'module' => 'hrm'],
            ['name' => 'Delete Personnel Documents', 'slug' => 'hrm.documents.delete', 'module' => 'hrm'],
            ['name' => 'Manage Personnel', 'slug' => 'hrm.manage', 'module' => 'hrm'],

            // Region Management
            ['name' => 'View Regions', 'slug' => 'regions.view', 'module' => 'regions'],
            ['name' => 'Create Regions', 'slug' => 'regions.create', 'module' => 'regions'],
            ['name' => 'Update Regions', 'slug' => 'regions.update', 'module' => 'regions'],
            ['name' => 'Delete Regions', 'slug' => 'regions.delete', 'module' => 'regions'],
            // Division Management
            ['name' => 'View Divisions', 'slug' => 'divisions.view', 'module' => 'divisions'],
            ['name' => 'Create Divisions', 'slug' => 'divisions.create', 'module' => 'divisions'],
            ['name' => 'Update Divisions', 'slug' => 'divisions.update', 'module' => 'divisions'],
            ['name' => 'Delete Divisions', 'slug' => 'divisions.delete', 'module' => 'divisions'],
            // Police Stations
            ['name' => 'View Police Stations', 'slug' => 'stations.view', 'module' => 'stations'],
            ['name' => 'Create Police Stations', 'slug' => 'stations.create', 'module' => 'stations'],
            ['name' => 'Update Police Stations', 'slug' => 'stations.update', 'module' => 'stations'],
            [
                'name' => 'Delete Police Stations',
                'slug' => 'stations.delete',
                'module' => 'stations',
                'description' => 'Delete police station records.',
            ],
            // Charge Office
            ['name' => 'View Charge Office', 'slug' => 'charge_office.view', 'module' => 'charge_office'],
            ['name' => 'Create Charge Office Records', 'slug' => 'charge_office.create', 'module' => 'charge_office'],
            ['name' => 'Update Charge Office Records', 'slug' => 'charge_office.update', 'module' => 'charge_office'],
            ['name' => 'Delete Charge Office Records', 'slug' => 'charge_office.delete', 'module' => 'charge_office'],
            // Police Posts
            ['name' => 'View Police Posts', 'slug' => 'police_posts.view', 'module' => 'police_posts'],
            ['name' => 'Create Police Posts', 'slug' => 'police_posts.create', 'module' => 'police_posts'],
            ['name' => 'Update Police Posts', 'slug' => 'police_posts.update', 'module' => 'police_posts'],
            [
                'name' => 'Delete Police Posts',
                'slug' => 'police_posts.delete',
                'module' => 'police_posts',
                'description' => 'Delete police post records.',
            ],
            // CID
            ['name' => 'View Cases', 'slug' => 'cases.view', 'module' => 'cid'],
            ['name' => 'Create Cases', 'slug' => 'cases.create', 'module' => 'cid'],
            ['name' => 'Update Cases', 'slug' => 'cases.update', 'module' => 'cid'],
            ['name' => 'Assign Cases', 'slug' => 'cases.assign', 'module' => 'cid'],
            ['name' => 'Review Cases', 'slug' => 'cases.review', 'module' => 'cid'],
            ['name' => 'Forward Cases', 'slug' => 'cases.forward', 'module' => 'cid'],
            ['name' => 'Recommend Cases', 'slug' => 'cases.recommend', 'module' => 'cid'],
            ['name' => 'Return Cases for Further Investigation', 'slug' => 'cases.return', 'module' => 'cid'],
            ['name' => 'Delete Cases', 'slug' => 'cases.delete', 'module' => 'cid'],
            ['name' => 'Close Cases with Final Disposition', 'slug' => 'cases.close', 'module' => 'cid'],
            ['name' => 'Maintain Case File Requirements', 'slug' => 'cases.case_file_requirements', 'module' => 'cid'],
            ['name' => 'View Statements', 'slug' => 'statements.view', 'module' => 'cid'],
            ['name' => 'Create Statements', 'slug' => 'statements.create', 'module' => 'cid'],
            ['name' => 'Submit Statements', 'slug' => 'statements.submit', 'module' => 'cid'],
            ['name' => 'Record Corrections and Supplementary Statements', 'slug' => 'statements.correct', 'module' => 'cid'],
            ['name' => 'Download Original Statement Documents', 'slug' => 'statements.download', 'module' => 'cid'],
            ['name' => 'View Confidential Statements', 'slug' => 'statements.confidential', 'module' => 'cid'],
            ['name' => 'Create Witness Statements', 'slug' => 'statements.witness.create', 'module' => 'cid'],
            ['name' => 'Create Voluntary Statements', 'slug' => 'statements.voluntary.create', 'module' => 'cid'],
            ['name' => 'Create Cautionary Statements', 'slug' => 'statements.cautionary.create', 'module' => 'cid'],
            ['name' => 'Update Statements', 'slug' => 'statements.update', 'module' => 'cid'],
            ['name' => 'Delete Statements', 'slug' => 'statements.delete', 'module' => 'cid'],
            ['name' => 'Submit Completed Investigation File to OIC', 'slug' => 'cases.submit_oic', 'module' => 'cid'],
            ['name' => 'Review OIC Case Files', 'slug' => 'cases.oic_review', 'module' => 'cid'],
            ['name' => 'Record OIC Case Decision', 'slug' => 'cases.oic_decide', 'module' => 'cid'],
            ['name' => 'Forward OIC Approved Case', 'slug' => 'cases.oic_forward', 'module' => 'cid'],
            ['name' => 'View CID Supervisory Reviews', 'slug' => 'cid.supervisory.view', 'module' => 'cid'],
            ['name' => 'Review CID Investigation Files', 'slug' => 'cid.supervisory.review', 'module' => 'cid'],
            ['name' => 'Approve CID Investigation Files', 'slug' => 'cid.supervisory.approve', 'module' => 'cid'],
            ['name' => 'Return CID Investigation Files', 'slug' => 'cid.supervisory.return', 'module' => 'cid'],
            ['name' => 'Forward CID Approved Files', 'slug' => 'cid.supervisory.forward', 'module' => 'cid'],
            ['name' => 'Assign CID Supervisory Reviews', 'slug' => 'cid.supervisory.assign', 'module' => 'cid'],

            // Traffic
            ['name' => 'View Traffic Records', 'slug' => 'traffic.view', 'module' => 'traffic'],
            ['name' => 'Create Traffic Records', 'slug' => 'traffic.create', 'module' => 'traffic'],
            ['name' => 'Update Traffic Records', 'slug' => 'traffic.update', 'module' => 'traffic'],
            ['name' => 'Delete Traffic Records', 'slug' => 'traffic.delete', 'module' => 'traffic'],

            // Digital Evidence
            ['name' => 'View Evidence', 'slug' => 'evidence.view', 'module' => 'evidence'],
            ['name' => 'Register Evidence', 'slug' => 'evidence.create', 'module' => 'evidence'],
            ['name' => 'Update Evidence', 'slug' => 'evidence.update', 'module' => 'evidence'],
            ['name' => 'Delete Evidence', 'slug' => 'evidence.delete', 'module' => 'evidence'],

            // Operations
            ['name' => 'View Operations', 'slug' => 'operations.view', 'module' => 'operations'],
            ['name' => 'Manage Operations', 'slug' => 'operations.manage', 'module' => 'operations'],
            ['name' => 'Create Operations', 'slug' => 'operations.create', 'module' => 'operations'],
            ['name' => 'Update Operations', 'slug' => 'operations.update', 'module' => 'operations'],
            ['name' => 'Delete Operations', 'slug' => 'operations.delete', 'module' => 'operations'],
            ['name' => 'Review Operations Applications', 'slug' => 'operations.review', 'module' => 'operations'],
            ['name' => 'Approve Operations Applications', 'slug' => 'operations.approve', 'module' => 'operations'],
            ['name' => 'Process Operations Clerk Applications', 'slug' => 'operations.clerk', 'module' => 'operations'],

            // Police Intelligence Unit
            ['name' => 'View PIU', 'slug' => 'piu.view', 'module' => 'piu'],
            ['name' => 'View PIU Admin Dashboard', 'slug' => 'piu.dashboard.view', 'module' => 'piu'],
            ['name' => 'View PIU Clerk Office', 'slug' => 'piu.clerk.view', 'module' => 'piu'],
            ['name' => 'View AntiCrime Unit', 'slug' => 'piu.acu.view', 'module' => 'piu'],
            ['name' => 'View Tourism Sector Unit', 'slug' => 'piu.tsu.view', 'module' => 'piu'],
            ['name' => 'View PIU Base', 'slug' => 'piu.base.view', 'module' => 'piu'],
            ['name' => 'View PIU Medic Center', 'slug' => 'piu.medic_center.view', 'module' => 'piu'],
            ['name' => 'View PIU Armory', 'slug' => 'piu.armory.view', 'module' => 'piu'],
            ['name' => 'View PIU Logistic Store', 'slug' => 'piu.logistic_store.view', 'module' => 'piu'],
            ['name' => 'Manage PIU', 'slug' => 'piu.manage', 'module' => 'piu'],

            // Reports and Analytics
            ['name' => 'View Reports', 'slug' => 'reports.view', 'module' => 'reports'],
            ['name' => 'Generate Reports', 'slug' => 'reports.generate', 'module' => 'reports'],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'module' => 'reports'],

            // Audit Logs
            ['name' => 'View Audit Logs', 'slug' => 'audit_logs.view', 'module' => 'audit_logs'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
