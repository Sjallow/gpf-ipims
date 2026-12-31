<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CidSupervisoryReview extends Model
{
    protected $table = 'cid_supervisory_reviews';

    protected $fillable = [
        'case_id',
        'case_submission_id',
        'workflow_type',
        'action_type',
        'workflow_stage',
        'previous_workflow_stage',
        'new_workflow_stage',
        'review_decision',
        'reason_for_return',
        'next_receiving_officer_id',
        'next_receiving_authority',
        'case_file_version',
        'action_at',
        'reviewing_officer_id',
        'assigned_to',
        'reviewing_designation',
        'status',
        'decision',
        'comments',
        'outstanding_issues',
        'expected_actions',
        'recommended_disposition',
        'receiving_authority',
        'previous_status',
        'new_status',
        'priority',
        'started_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'action_at' => 'datetime',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(CaseSubmission::class, 'case_submission_id');
    }

    public function reviewingOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewing_officer_id');
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
