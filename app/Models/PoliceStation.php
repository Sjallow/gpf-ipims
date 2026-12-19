<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PoliceStation extends Model
{
    protected $fillable = [
        'division_id',
        'name',
        'code',
        'address',
        'telephone',
        'email',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    public function policePosts(): HasMany
{
    return $this->hasMany(PolicePost::class);
}
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
