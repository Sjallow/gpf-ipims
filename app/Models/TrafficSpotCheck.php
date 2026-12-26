<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrafficSpotCheck extends Model
{
    protected $fillable = [
        'reference',
        'location',
        'checked_at',
        'vehicle_registration',
        'driver_name',
        'driving_license_number',
        'outcome',
        'observations',
        'checked_by',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
        ];
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
