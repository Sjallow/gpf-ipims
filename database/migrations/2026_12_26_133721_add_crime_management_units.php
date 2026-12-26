<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $crimeManagement = DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['CRIME MANAGEMENT UNIT'])
            ->first();

        if ($crimeManagement === null) {
            throw new RuntimeException('CRIME MANAGEMENT UNIT department not found.');
        }

        $timestamp = now();

        foreach ([
            [
                'name' => 'CRIMINAL RECORD OFFICE',
                'code' => 'CRO',
                'description' => 'Responsible for issuing Certificates of Character.',
            ],
            [
                'name' => 'DIGITAL FORENSICS LAB',
                'code' => 'DFL',
                'description' => 'Responsible for forensics.',
            ],
        ] as $department) {
            $existing = DB::table('departments')
                ->where('name', $department['name'])
                ->first();

            if ($existing === null) {
                DB::table('departments')->insert([
                    ...$department,
                    'parent_id' => $crimeManagement->id,
                    'status' => 'active',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            } else {
                DB::table('departments')
                    ->where('id', $existing->id)
                    ->update([
                        'code' => $department['code'],
                        'description' => $department['description'],
                        'parent_id' => $crimeManagement->id,
                        'status' => 'active',
                        'updated_at' => $timestamp,
                    ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('departments')
            ->whereIn('name', ['CRIMINAL RECORD OFFICE', 'DIGITAL FORENSICS LAB'])
            ->delete();
    }
};
