<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharacterCertificateApplication extends Model
{
    protected $fillable = [
        'reference_number', 'full_name', 'date_of_birth', 'place_of_birth', 'nationality',
        'national_id', 'phone', 'email', 'address', 'purpose', 'notes', 'status',
        'processing_notes', 'processed_by', 'issued_at', 'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'issued_at' => 'datetime',
        ];
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
