<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = [
        'case_id',
        'exhibit_number',
        'name',
        'evidence_type',
        'description',
        'collected_at',
        'collection_location',
        'collected_by',
        'condition',
        'storage_location',
        'status',
        'attachments',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'collected_at' => 'datetime',
            'attachments' => 'array',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}
