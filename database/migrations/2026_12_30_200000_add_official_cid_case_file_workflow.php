<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->string('cid_official_stage')->nullable()->after('cid_supervisory_status');
            $table->string('cid_official_status')->nullable()->after('cid_official_stage');
            $table->foreignId('cid_official_current_authority_id')->nullable()->after('cid_official_status')->constrained('users')->nullOnDelete();
            $table->foreignId('cid_official_submission_id')->nullable()->after('cid_official_current_authority_id')->constrained('case_submissions')->nullOnDelete();
            $table->timestamp('cid_official_received_at')->nullable();
            $table->timestamp('cid_official_completed_at')->nullable();
            $table->string('cid_official_outcome')->nullable();
            $table->index(['cid_official_stage', 'cid_official_status', 'cid_official_current_authority_id'], 'cases_official_workflow_idx');
        });

        Schema::table('case_submissions', function (Blueprint $table) {
            $table->string('workflow_type')->default('oic')->after('status');
            $table->foreignId('receiving_authority_id')->nullable()->after('receiving_oic_id')->constrained('users')->restrictOnDelete();
            $table->index(['workflow_type', 'status', 'submitted_at']);
        });

        Schema::table('cid_supervisory_assignments', function (Blueprint $table) {
            $table->string('designation')->nullable()->after('scope_id');
            $table->index(['user_id', 'designation', 'active'], 'cid_assign_user_designation_active_idx');
        });

        Schema::table('cid_supervisory_reviews', function (Blueprint $table) {
            $table->dropUnique('cid_supervisory_reviews_case_submission_id_unique');
            $table->string('workflow_type')->default('legacy')->after('case_submission_id');
            $table->string('action_type')->nullable()->after('workflow_type');
            $table->string('workflow_stage')->nullable()->after('action_type');
            $table->string('previous_workflow_stage')->nullable();
            $table->string('new_workflow_stage')->nullable();
            $table->string('review_decision')->nullable();
            $table->text('reason_for_return')->nullable();
            $table->foreignId('next_receiving_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('next_receiving_authority')->nullable();
            $table->unsignedInteger('case_file_version')->nullable();
            $table->timestamp('action_at')->nullable();
            $table->index(['case_id', 'workflow_type', 'action_at'], 'cid_reviews_case_workflow_action_idx');
        });
    }

    public function down(): void
    {
        Schema::table('cid_supervisory_reviews', function (Blueprint $table) {
            $table->dropIndex('cid_reviews_case_workflow_action_idx');
            $table->dropConstrainedForeignId('next_receiving_officer_id');
            $table->dropColumn([
                'workflow_type', 'action_type', 'workflow_stage', 'previous_workflow_stage',
                'new_workflow_stage', 'review_decision', 'reason_for_return',
                'next_receiving_authority', 'case_file_version', 'action_at',
            ]);
            $table->unique('case_submission_id');
        });
        Schema::table('cid_supervisory_assignments', function (Blueprint $table) {
            $table->dropIndex('cid_assign_user_designation_active_idx');
            $table->dropColumn('designation');
        });
        Schema::table('case_submissions', function (Blueprint $table) {
            $table->dropIndex(['workflow_type', 'status', 'submitted_at']);
            $table->dropConstrainedForeignId('receiving_authority_id');
            $table->dropColumn('workflow_type');
        });
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex('cases_official_workflow_idx');
            $table->dropConstrainedForeignId('cid_official_current_authority_id');
            $table->dropConstrainedForeignId('cid_official_submission_id');
            $table->dropColumn([
                'cid_official_stage', 'cid_official_status', 'cid_official_received_at',
                'cid_official_completed_at', 'cid_official_outcome',
            ]);
        });
    }
};
