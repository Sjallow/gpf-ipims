<?php

namespace Database\Seeders;

use App\Models\PiuCompany;
use Illuminate\Database\Seeder;

class PiuCompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['Delta Company', 'DELTA', 1, 'Rotating PIU operational duty company.'],
            ['VIP Company', 'VIP', 2, 'VIP protection duties.'],
            ['Bravo Company', 'BRAVO', 3, 'Rotating PIU operational duty company.'],
            ['Charlie Company', 'CHARLIE', 4, 'Rotating PIU operational duty company.'],
            ['Alpha Company', 'ALPHA', 5, 'Daily piquet and guard-post duties.'],
        ];

        foreach ($companies as [$name, $code, $order, $description]) {
            PiuCompany::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'description' => $description,
                    'rotation_order' => $order,
                    'is_active' => true,
                ],
            );
        }
    }
}
