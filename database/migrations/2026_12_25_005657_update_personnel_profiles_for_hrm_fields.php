<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
            $table->dropColumn('supervisor_id');
            $table->dropColumn('phone');
            $table->dropColumn('appointment_date');
        });

        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->string('name')->nullable()->after('user_id');
            $table->string('surname')->nullable()->after('name');
            $table->unsignedTinyInteger('age')->nullable()->after('surname');
            $table->string('telephone', 30)->nullable()->after('age');
            $table->text('address')->nullable()->after('telephone');
            $table->date('date_of_enlistment')->nullable()->after('address');
            $table->string('regiment')->nullable()->after('rank');
        });
    }

    public function down(): void
    {
        Schema::table('personnel_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'surname',
                'age',
                'telephone',
                'address',
                'date_of_enlistment',
                'regiment',
            ]);
            $table->string('phone', 30)->nullable();
            $table->date('appointment_date')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('personnel_profiles')->nullOnDelete();
        });
    }
};
