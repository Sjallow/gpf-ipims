<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonnelProfile extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'surname',
        'profile_picture',
        'age',
        'telephone',
        'address',
        'date_of_enlistment',
        'rank',
        'promotion_date',
        'next_promotion_due_date',
        'regiment',
        'service_number',
        'rank_level',
        'department_id',
        'employment_status',
        'police_station_id',
        'police_post_id',
    ];

    protected function casts(): array
    {
        return [
            'rank_level' => 'integer',
            'age' => 'integer',
            'date_of_enlistment' => 'date',
            'promotion_date' => 'date',
            'next_promotion_due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PersonnelDocument::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(PersonnelPromotion::class);
    }

    public function postings(): HasMany
    {
        return $this->hasMany(PersonnelPosting::class);
    }

    public function policeStation(): BelongsTo
    {
        return $this->belongsTo(PoliceStation::class);
    }

    public function policePost(): BelongsTo
    {
        return $this->belongsTo(PolicePost::class);
    }
}
