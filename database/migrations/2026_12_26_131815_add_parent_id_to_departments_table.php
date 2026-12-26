<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('description')
                ->constrained('departments')
                ->nullOnDelete();
        });

        $crimeManagement = DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['CRIME MANAGEMENT UNIT'])
            ->first();

        $seriousInvestigation = DB::table('departments')
            ->whereRaw('UPPER(name) = ?', ['SERIOUS INVESTIGATION UNIT'])
            ->first();

        if ($crimeManagement !== null && $seriousInvestigation !== null) {
            DB::table('departments')
                ->where('id', $seriousInvestigation->id)
                ->update(['parent_id' => $crimeManagement->id]);
        }
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
