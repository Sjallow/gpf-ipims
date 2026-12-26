<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrafficFine extends Model
{
    protected $fillable = [
        'reference',
        'traffic_law_id',
        'offender_name',
        'driving_license_number',
        'vehicle_registration',
        'offence',
        'notes',
        'location',
        'amount',
        'status',
        'issued_at',
        'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function law(): BelongsTo
    {
        return $this->belongsTo(TrafficLaw::class, 'traffic_law_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
