<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Statement extends Model
{
    protected $fillable = [
        'case_id',
        'reference_number',
        'category',
        'relation_type',
        'parent_statement_id',
        'version_number',
        'person_id',
        'recording_officer_id',
        'recording_officer_name',
        'police_station_id',
        'obtained_at',
        'location',
        'language',
        'interpreter_name',
        'interpreter_contact',
        'interpreter_details',
        'statement_text',
        'voluntary_procedure_details',
        'voluntary_consent_confirmed',
        'cautionary_procedure_details',
        'cautionary_warning_given',
        'cautionary_warning_at',
        'cautionary_warning_language',
        'cautionary_warning_by',
        'cautionary_rights_explanation',
        'acknowledgement_status',
        'signature_status',
        'signed_at',
        'signed_by',
        'confidentiality',
        'status',
        'modification_reason',
        'original_document_disk',
        'original_document_path',
        'original_document_name',
        'original_document_mime',
        'original_document_size',
        'original_document_hash',
        'created_by',
        'submitted_by',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'obtained_at' => 'datetime',
            'cautionary_warning_at' => 'datetime',
            'signed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'voluntary_consent_confirmed' => 'boolean',
            'cautionary_warning_given' => 'boolean',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(CasePerson::class, 'person_id');
    }

    public function recordingOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recording_officer_id');
    }

    public function policeStation(): BelongsTo
    {
        return $this->belongsTo(PoliceStation::class, 'police_station_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Statement::class, 'parent_statement_id');
    }

    public function relatedStatements(): HasMany
    {
        return $this->hasMany(Statement::class, 'parent_statement_id');
    }
}
