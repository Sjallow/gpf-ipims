<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoliceCase extends Model
{
    protected $table = 'cases';

    protected $attributes = [
        'confidentiality' => 'internal',
    ];

    protected $fillable = [
        'case_number',
        'title',
        'category',
        'confidentiality',
        'investigating_officer',
        'summary',
        'status',
        'administrative_status',
        'final_disposition',
        'status_reconciled_at',
        'registered_by',
        'region_id',
        'date_reported',
        'police_station_id',
        'offence_nature',
        'complaintant',
        'victim',
        'suspect',
        'incident_location',
        'initial_statement',
        'reporting_officer',
        'assigned_investigator',
        'assigned_investigator_id',
        'investigation_team',
        'investigation_findings',
        'investigation_report',
        'outstanding_tasks',
        'supervisor_status',
        'oic_status',
        'cid_supervisory_status',
        'cid_supervisory_priority',
        'cid_supervisory_assigned_to',
        'cid_supervisory_started_at',
        'cid_supervisory_due_at',
        'cid_official_stage',
        'cid_official_status',
        'cid_official_current_authority_id',
        'cid_official_submission_id',
        'cid_official_received_at',
        'cid_official_completed_at',
        'cid_official_outcome',
        'workflow_status',
        'report_prepared_at',
        'oic_submitted_at',
        'oic_approved_at',
        'next_authority',
        'next_authority_at',
        'forwarded_for_prosecution_at',
        'concluded_at',
        'investigation_due_at',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function policeStation(): BelongsTo
    {
        return $this->belongsTo(PoliceStation::class);
    }

    public function assignedInvestigator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_investigator_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function investigations(): HasMany
    {
        return $this->hasMany(Investigation::class, 'case_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'case_id');
    }

    public function persons(): HasMany
    {
        return $this->hasMany(CasePerson::class, 'case_id');
    }

    public function statements(): HasMany
    {
        return $this->hasMany(Statement::class, 'case_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(CaseSubmission::class, 'case_id');
    }

    public function oicDecisions(): HasMany
    {
        return $this->hasMany(OicDecision::class, 'case_id');
    }

    public function supervisoryReviews(): HasMany
    {
        return $this->hasMany(CidSupervisoryReview::class, 'case_id');
    }

    public function supervisoryAssignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cid_supervisory_assigned_to');
    }

    public function officialCurrentAuthority(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cid_official_current_authority_id');
    }

    public function officialSubmission(): BelongsTo
    {
        return $this->belongsTo(CaseSubmission::class, 'cid_official_submission_id');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(CaseStatusHistory::class, 'case_id');
    }

    public function fileRequirements(): HasMany
    {
        return $this->hasMany(CaseFileRequirement::class, 'case_id');
    }

    protected function casts(): array
    {
        return [
            'complaintant' => 'array',
            'victim' => 'array',
            'suspect' => 'array',
            'investigation_team' => 'array',
            'date_reported' => 'date',
            'investigation_due_at' => 'date',
            'forwarded_for_prosecution_at' => 'datetime',
            'concluded_at' => 'datetime',
            'oic_submitted_at' => 'datetime',
            'oic_approved_at' => 'datetime',
            'next_authority_at' => 'datetime',
            'report_prepared_at' => 'datetime',
            'cid_supervisory_started_at' => 'datetime',
            'cid_supervisory_due_at' => 'datetime',
            'cid_official_received_at' => 'datetime',
            'cid_official_completed_at' => 'datetime',
        ];
    }
}
