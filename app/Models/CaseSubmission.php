<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CaseSubmission extends Model
{
    protected $fillable = [
        'case_id',
        'submitted_by',
        'receiving_oic_id',
        'submission_reference',
        'status',
        'workflow_type',
        'receiving_authority_id',
        'submitted_at',
        'case_file',
        'case_file_hash',
        'investigation_report',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'case_file' => 'array',
            'case_file_hash' => 'array',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function receivingOic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiving_oic_id');
    }

    public function receivingAuthority(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiving_authority_id');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(OicDecision::class, 'case_submission_id');
    }

    protected static function booted(): void
    {
        static::updating(function (CaseSubmission $submission): void {
            $immutable = [
                'case_id',
                'submitted_by',
                'receiving_oic_id',
                'submission_reference',
                'submitted_at',
                'case_file',
                'case_file_hash',
                'investigation_report',
            ];
            abort_if(
                collect($immutable)->contains(fn (string $attribute): bool => $submission->isDirty($attribute)),
                403,
                'Submitted case-file versions cannot be altered.',
            );
        });
    }
}
