<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPermit extends Model
{
    protected $fillable = [
        'reference',
        'applicant_name',
        'applicant_address',
        'organization',
        'telephone',
        'email',
        'event_name',
        'event_type',
        'starts_at',
        'ends_at',
        'venue',
        'address',
        'expected_attendees',
        'event_description',
        'public_safety_plan',
        'special_requirements',
        'piu_deployment_requested',
        'deployment_support_unit',
        'piu_deployment_notes',
        'status',
        'commissioner_notes',
        'aig_notes',
        'decision_reason',
        'permit_number',
        'reviewed_by',
        'approved_by',
        'commissioner_acknowledged_by',
        'commissioner_acknowledged_at',
        'aig_approved_by',
        'aig_approved_at',
        'sent_to_clerk_by',
        'sent_to_clerk_at',
        'clerk_processed_by',
        'clerk_processed_at',
        'clerk_notes',
        'reviewed_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'piu_deployment_requested' => 'boolean',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'commissioner_acknowledged_at' => 'datetime',
            'aig_approved_at' => 'datetime',
            'sent_to_clerk_at' => 'datetime',
            'clerk_processed_at' => 'datetime',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
