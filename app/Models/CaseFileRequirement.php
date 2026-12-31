<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseFileRequirement extends Model
{
    protected $fillable = [
        'case_id',
        'component_key',
        'status',
        'notes',
        'updated_by',
    ];

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
