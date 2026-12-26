<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArmoryItem extends Model
{
    protected $fillable = [
        'asset_number', 'name', 'category', 'serial_number', 'status', 'condition',
        'description', 'current_holder_id', 'created_by', 'updated_by',
    ];

    public function holder(): BelongsTo
    {
        return $this->belongsTo(PersonnelProfile::class, 'current_holder_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ArmoryTransaction::class)->latest('transaction_at');
    }
}
