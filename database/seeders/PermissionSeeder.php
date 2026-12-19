<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'module' => 'users'],
            ['name' => 'Suspend Users', 'slug' => 'users.suspend', 'module' => 'users'],

            // Role Management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'module' => 'roles'],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'module' => 'roles'],
            ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'module' => 'roles'],
            ['name' => 'Assign Roles', 'slug' => 'roles.assign', 'module' => 'roles'],

            // Department Management
            ['name' => 'View Departments', 'slug' => 'departments.view', 'module' => 'departments'],
            ['name' => 'Create Departments', 'slug' => 'departments.create', 'module' => 'departments'],
            ['name' => 'Update Departments', 'slug' => 'departments.update', 'module' => 'departments'],

            // Region Management
['name' => 'View Regions', 'slug' => 'regions.view', 'module' => 'regions'],
['name' => 'Create Regions', 'slug' => 'regions.create', 'module' => 'regions'],
['name' => 'Update Regions', 'slug' => 'regions.update', 'module' => 'regions'],
// Division Management
['name' => 'View Divisions', 'slug' => 'divisions.view', 'module' => 'divisions'],
['name' => 'Create Divisions', 'slug' => 'divisions.create', 'module' => 'divisions'],
['name' => 'Update Divisions', 'slug' => 'divisions.update', 'module' => 'divisions'],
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

            // Traffic
            ['name' => 'View Traffic Records', 'slug' => 'traffic.view', 'module' => 'traffic'],
            ['name' => 'Create Traffic Records', 'slug' => 'traffic.create', 'module' => 'traffic'],
            ['name' => 'Update Traffic Records', 'slug' => 'traffic.update', 'module' => 'traffic'],

            // Digital Evidence
            ['name' => 'View Evidence', 'slug' => 'evidence.view', 'module' => 'evidence'],
            ['name' => 'Register Evidence', 'slug' => 'evidence.create', 'module' => 'evidence'],
            ['name' => 'Update Evidence', 'slug' => 'evidence.update', 'module' => 'evidence'],

            // Operations
            ['name' => 'View Operations', 'slug' => 'operations.view', 'module' => 'operations'],
            ['name' => 'Manage Operations', 'slug' => 'operations.manage', 'module' => 'operations'],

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
