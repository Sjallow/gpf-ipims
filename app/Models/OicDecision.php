<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OicDecision extends Model
{
    protected $fillable = [
        'case_submission_id',
        'case_id',
        'reviewing_officer_id',
        'decision',
        'comments',
        'reason',
        'next_authority',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(CaseSubmission::class, 'case_submission_id');
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function reviewingOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewing_officer_id');
    }
}
