<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStatusHistory extends Model
{
    protected $table = 'case_status_history';

    protected $fillable = [
        'case_id',
        'changed_by',
        'from_administrative_status',
        'to_administrative_status',
        'from_workflow_status',
        'to_workflow_status',
        'from_supervisor_status',
        'to_supervisor_status',
        'from_oic_status',
        'to_oic_status',
        'from_final_disposition',
        'to_final_disposition',
        'reason',
        'changed_at',
    ];

    protected function casts(): array
    {
        return ['changed_at' => 'datetime'];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
