<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('evidences', 'attachments')) {
            Schema::table('evidences', function (Blueprint $table) {
                $table->json('attachments')->nullable()->after('status');
            });
        }

        if (Schema::hasColumn('evidences', 'attachment')) {
            foreach (DB::table('evidences')->whereNotNull('attachment')->get(['id', 'attachment']) as $evidence) {
                DB::table('evidences')
                    ->where('id', $evidence->id)
                    ->update(['attachments' => json_encode([$evidence->attachment])]);
            }

            Schema::table('evidences', function (Blueprint $table) {
                $table->dropColumn('attachment');
            });
        }
    }

    public function down(): void
    {
        Schema::table('evidences', function (Blueprint $table) {
            $table->string('attachment')->nullable()->after('status');
        });

        foreach (DB::table('evidences')->whereNotNull('attachments')->get(['id', 'attachments']) as $evidence) {
            $attachments = json_decode($evidence->attachments, true);
            DB::table('evidences')
                ->where('id', $evidence->id)
                ->update(['attachment' => is_array($attachments) ? ($attachments[0] ?? null) : null]);
        }

        Schema::table('evidences', function (Blueprint $table) {
            $table->dropColumn('attachments');
        });
    }
};
