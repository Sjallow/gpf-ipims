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

        DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['SERIOUS INVESTIGATION UNIT'])
            ->update([
                'name' => 'SERIOUS CRIME',
                'parent_id' => $crimeManagement->id,
                'updated_at' => $timestamp,
            ]);

        DB::table('departments')
            ->whereRaw('UPPER(name) IN (?, ?)', ['DIGITAL FORENSICS LAB', 'DIGITAL FORENSIC LAB'])
            ->update([
                'name' => 'DIGITAL FORENSIC LAB',
                'parent_id' => $crimeManagement->id,
                'updated_at' => $timestamp,
            ]);

        DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['CRIMINAL RECORD OFFICE'])
            ->update([
                'parent_id' => $crimeManagement->id,
                'updated_at' => $timestamp,
            ]);
    }

    public function down(): void
    {
        DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['SERIOUS CRIME'])
            ->update(['name' => 'SERIOUS INVESTIGATION UNIT']);

        DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['DIGITAL FORENSIC LAB'])
            ->update(['name' => 'DIGITAL FORENSICS LAB']);
    }
};
