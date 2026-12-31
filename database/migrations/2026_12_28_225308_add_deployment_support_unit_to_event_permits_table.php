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
        Schema::table('event_permits', function (Blueprint $table) {
            $table->string('deployment_support_unit', 20)->nullable()->after('piu_deployment_requested');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_permits', function (Blueprint $table) {
            $table->dropColumn('deployment_support_unit');
        });
    }
};
