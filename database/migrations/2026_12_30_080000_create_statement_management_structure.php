<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_persons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('person_type');
            $table->string('name');
            $table->string('contact')->nullable();
            $table->string('address')->nullable();
            $table->string('identification')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['case_id', 'person_type']);
        });

        Schema::create('statement_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('next_number')->default(1);
            $table->timestamps();
            $table->unique(['category', 'year']);
        });

        Schema::create('statements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('reference_number')->unique();
            $table->string('category');
            $table->string('relation_type')->default('original');
            $table->foreignId('parent_statement_id')->nullable()->constrained('statements')->restrictOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->foreignId('person_id')->constrained('case_persons')->restrictOnDelete();
            $table->foreignId('recording_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recording_officer_name');
            $table->foreignId('police_station_id')->constrained('police_stations')->restrictOnDelete();
            $table->dateTime('obtained_at');
            $table->string('location');
            $table->string('language');
            $table->string('interpreter_name')->nullable();
            $table->string('interpreter_contact')->nullable();
            $table->text('interpreter_details')->nullable();
            $table->longText('statement_text');
            $table->text('voluntary_procedure_details')->nullable();
            $table->boolean('voluntary_consent_confirmed')->nullable();
            $table->text('cautionary_procedure_details')->nullable();
            $table->boolean('cautionary_warning_given')->nullable();
            $table->dateTime('cautionary_warning_at')->nullable();
            $table->string('cautionary_warning_language')->nullable();
            $table->string('cautionary_warning_by')->nullable();
            $table->text('cautionary_rights_explanation')->nullable();
            $table->string('acknowledgement_status')->default('pending');
            $table->string('signature_status')->default('pending');
            $table->dateTime('signed_at')->nullable();
            $table->string('signed_by')->nullable();
            $table->string('confidentiality')->default('internal');
            $table->string('status')->default('draft');
            $table->text('modification_reason')->nullable();
            $table->string('original_document_disk')->default('local');
            $table->string('original_document_path')->nullable();
            $table->string('original_document_name')->nullable();
            $table->string('original_document_mime')->nullable();
            $table->unsignedBigInteger('original_document_size')->nullable();
            $table->string('original_document_hash', 64)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['case_id', 'category', 'status']);
            $table->index(['case_id', 'person_id']);
            $table->index(['parent_statement_id', 'relation_type']);
        });

        DB::table('cases')
            ->select(['id', 'complaintant', 'suspect', 'victim'])
            ->orderBy('id')
            ->each(function (object $case): void {
                foreach (['complaintant', 'suspect', 'victim'] as $type) {
                    $person = json_decode((string) $case->{$type}, true);
                    if (! is_array($person) || empty($person['name'])) {
                        continue;
                    }

                    DB::table('case_persons')->insert([
                        'case_id' => $case->id,
                        'person_type' => $type,
                        'name' => $person['name'],
                        'contact' => $person['contact'] ?? null,
                        'address' => $person['address'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('statements');
        Schema::dropIfExists('statement_sequences');
        Schema::dropIfExists('case_persons');
    }
};
