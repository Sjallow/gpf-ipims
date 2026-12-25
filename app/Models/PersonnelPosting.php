<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelPosting extends Model
{
    protected $fillable = [
        'personnel_profile_id',
        'movement_type',
        'from_police_station_id',
        'from_police_post_id',
        'to_police_station_id',
        'to_police_post_id',
        'effective_date',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
        ];
    }

    public function personnelProfile(): BelongsTo
    {
        return $this->belongsTo(PersonnelProfile::class);
    }

    public function fromStation(): BelongsTo
    {
        return $this->belongsTo(PoliceStation::class, 'from_police_station_id');
    }

    public function fromPost(): BelongsTo
    {
        return $this->belongsTo(PolicePost::class, 'from_police_post_id');
    }

    public function toStation(): BelongsTo
    {
        return $this->belongsTo(PoliceStation::class, 'to_police_station_id');
    }

    public function toPost(): BelongsTo
    {
        return $this->belongsTo(PolicePost::class, 'to_police_post_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
