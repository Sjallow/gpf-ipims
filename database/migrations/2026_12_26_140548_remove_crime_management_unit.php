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
            return;
        }

        DB::table('departments')
            ->where('parent_id', $crimeManagement->id)
            ->update(['parent_id' => null]);

        DB::table('departments')
            ->where('id', $crimeManagement->id)
            ->delete();
    }

    public function down(): void
    {
        // The original parent relationship cannot be reconstructed safely.
    }
};
