<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class HRMSeeder extends Seeder
{
    public function run(): void
    {
        Department::updateOrCreate(
            ['code' => 'HRM'],
            [
                'name' => 'Human Resource Management',
                'description' => 'Handles personnel records and workforce administration from the Inspector General of Police to junior officers.',
                'status' => 'active',
            ],
        );
    }
}
