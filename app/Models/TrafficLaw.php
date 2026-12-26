<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrafficLaw extends Model
{
    protected $fillable = [
        'reference',
        'title',
        'description',
        'default_fine',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_fine' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function fines(): HasMany
    {
        return $this->hasMany(TrafficFine::class);
    }
}
