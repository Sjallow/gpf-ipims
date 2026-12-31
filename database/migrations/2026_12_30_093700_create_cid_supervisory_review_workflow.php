<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cases', 'cid_supervisory_status')) {
            Schema::table('cases', function (Blueprint $table) {
                $table->string('cid_supervisory_status')->default('not_applicable')->after('oic_status');
                $table->string('cid_supervisory_priority')->default('normal');
                $table->foreignId('cid_supervisory_assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('cid_supervisory_started_at')->nullable();
                $table->timestamp('cid_supervisory_due_at')->nullable();
            });
        }
        if (
            Schema::hasTable('cid_supervisory_assignments')
            && ! collect(Schema::getIndexes('cid_supervisory_assignments'))->contains('name', 'cid_assign_user_scope_active_idx')
        ) {
            Schema::table('cid_supervisory_assignments', function (Blueprint $table) {
                $table->index(
                    ['user_id', 'scope_type', 'scope_id', 'active'],
                    'cid_assign_user_scope_active_idx',
                );
            });
        }
        if (! collect(Schema::getIndexes('cases'))->contains('name', 'cases_supervisory_status_priority_due_idx')) {
            Schema::table('cases', function (Blueprint $table) {
                $table->index(
                    ['cid_supervisory_status', 'cid_supervisory_priority', 'cid_supervisory_due_at'],
                    'cases_supervisory_status_priority_due_idx',
                );
            });
        }

        if (! Schema::hasTable('cid_supervisory_assignments')) {
            Schema::create('cid_supervisory_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('scope_type');
                $table->unsignedBigInteger('scope_id')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps();
                $table->index(
                    ['user_id', 'scope_type', 'scope_id', 'active'],
                    'cid_assign_user_scope_active_idx',
                );
            });
        }

        if (! Schema::hasTable('cid_supervisory_reviews')) {
            Schema::create('cid_supervisory_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
                $table->foreignId('case_submission_id')->constrained('case_submissions')->restrictOnDelete();
                $table->foreignId('reviewing_officer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reviewing_designation')->nullable();
                $table->string('status')->default('awaiting_review');
                $table->string('decision')->nullable();
                $table->text('comments')->nullable();
                $table->text('outstanding_issues')->nullable();
                $table->text('expected_actions')->nullable();
                $table->string('recommended_disposition')->nullable();
                $table->string('receiving_authority')->nullable();
                $table->string('previous_status')->nullable();
                $table->string('new_status')->nullable();
                $table->string('priority')->default('normal');
                $table->timestamp('started_at')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->index(['case_id', 'status', 'reviewed_at']);
                $table->index(['case_submission_id', 'status']);
                $table->unique('case_submission_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cid_supervisory_reviews');
        Schema::dropIfExists('cid_supervisory_assignments');
        Schema::table('cases', function (Blueprint $table) {
            $table->dropIndex('cases_supervisory_status_priority_due_idx');
            $table->dropConstrainedForeignId('cid_supervisory_assigned_to');
            $table->dropColumn([
                'cid_supervisory_status',
                'cid_supervisory_priority',
                'cid_supervisory_started_at',
                'cid_supervisory_due_at',
            ]);
        });
    }
};
