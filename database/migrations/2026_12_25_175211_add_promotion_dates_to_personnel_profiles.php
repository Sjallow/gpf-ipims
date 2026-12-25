<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->date('promotion_date')->nullable()->after('rank');
            $table->date('next_promotion_due_date')->nullable()->after('promotion_date')->index();
        });

        foreach (DB::table('personnel_profiles')->get(['id']) as $profile) {
            $promotionDate = DB::table('personnel_promotions')
                ->where('personnel_profile_id', $profile->id)
                ->where('status', 'promoted')
                ->whereNotNull('effective_date')
                ->orderByDesc('effective_date')
                ->value('effective_date');

            if ($promotionDate) {
                DB::table('personnel_profiles')
                    ->where('id', $profile->id)
                    ->update([
                        'promotion_date' => $promotionDate,
                        'next_promotion_due_date' => Carbon::parse($promotionDate)->addYears(3)->toDateString(),
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->dropIndex(['next_promotion_due_date']);
            $table->dropColumn(['promotion_date', 'next_promotion_due_date']);
        });
    }
};
