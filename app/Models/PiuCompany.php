<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PiuCompany extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'rotation_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function dutyPeriods(): HasMany
    {
        return $this->hasMany(PiuDutyPeriod::class, 'company_id');
    }
}
