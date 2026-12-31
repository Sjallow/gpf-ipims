<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->string('workflow_status')->default('investigation_in_progress')->after('status');
            $table->timestamp('report_prepared_at')->nullable();
            $table->foreignId('assigned_investigator_id')->nullable()->after('assigned_investigator')->constrained('users')->nullOnDelete();
            $table->index(['workflow_status', 'oic_status']);
        });

        Schema::table('case_submissions', function (Blueprint $table) {
            $table->foreignId('receiving_oic_id')->nullable()->after('submitted_by')->constrained('users')->restrictOnDelete();
            $table->index(['receiving_oic_id', 'status', 'submitted_at']);
        });

        Schema::table('oic_decisions', function (Blueprint $table) {
            $table->text('reason')->nullable()->after('comments');
        });
    }

    public function down(): void
    {
        Schema::table('oic_decisions', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
        Schema::table('case_submissions', function (Blueprint $table) {
            $table->dropIndex(['receiving_oic_id', 'status', 'submitted_at']);
            $table->dropConstrainedForeignId('receiving_oic_id');
        });
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex(['workflow_status', 'oic_status']);
            $table->dropConstrainedForeignId('assigned_investigator_id');
            $table->dropColumn(['workflow_status', 'report_prepared_at']);
        });
    }
};
