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
            $table->foreignId('commissioner_acknowledged_by')->nullable()->after('approved_by')->constrained('users')->nullOnDelete();
            $table->timestamp('commissioner_acknowledged_at')->nullable()->after('commissioner_acknowledged_by');
            $table->foreignId('aig_approved_by')->nullable()->after('commissioner_acknowledged_at')->constrained('users')->nullOnDelete();
            $table->timestamp('aig_approved_at')->nullable()->after('aig_approved_by');
            $table->foreignId('sent_to_clerk_by')->nullable()->after('aig_approved_at')->constrained('users')->nullOnDelete();
            $table->timestamp('sent_to_clerk_at')->nullable()->after('sent_to_clerk_by');
            $table->foreignId('clerk_processed_by')->nullable()->after('sent_to_clerk_at')->constrained('users')->nullOnDelete();
            $table->timestamp('clerk_processed_at')->nullable()->after('clerk_processed_by');
            $table->text('clerk_notes')->nullable()->after('clerk_processed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_permits', function (Blueprint $table) {
            $table->dropConstrainedForeignId('clerk_processed_by');
            $table->dropColumn(['clerk_processed_at']);
            $table->dropConstrainedForeignId('sent_to_clerk_by');
            $table->dropColumn(['sent_to_clerk_at']);
            $table->dropConstrainedForeignId('aig_approved_by');
            $table->dropColumn(['aig_approved_at']);
            $table->dropConstrainedForeignId('commissioner_acknowledged_by');
            $table->dropColumn(['commissioner_acknowledged_at']);
            $table->dropColumn(['clerk_notes']);
        });
    }
};
