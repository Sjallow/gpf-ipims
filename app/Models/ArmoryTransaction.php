<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArmoryTransaction extends Model
{
    protected $fillable = [
        'armory_item_id', 'personnel_profile_id', 'type', 'transaction_at', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return ['transaction_at' => 'datetime'];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ArmoryItem::class, 'armory_item_id');
    }

    public function personnelProfile(): BelongsTo
    {
        return $this->belongsTo(PersonnelProfile::class);
    }
}
