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
        'age',
        'telephone',
        'address',
        'date_of_enlistment',
        'rank',
        'regiment',
        'service_number',
        'rank_level',
        'department_id',
        'employment_status',
    ];

    protected function casts(): array
    {
        return [
            'rank_level' => 'integer',
            'age' => 'integer',
            'date_of_enlistment' => 'date',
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
}
