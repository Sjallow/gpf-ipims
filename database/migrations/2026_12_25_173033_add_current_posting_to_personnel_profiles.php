<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->foreignId('police_station_id')->nullable()->after('department_id')->constrained('police_stations')->nullOnDelete();
            $table->foreignId('police_post_id')->nullable()->after('police_station_id')->constrained('police_posts')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('police_post_id');
            $table->dropConstrainedForeignId('police_station_id');
        });
    }
};
