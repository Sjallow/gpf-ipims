<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CasePerson extends Model
{
    protected $table = 'case_persons';

    protected $fillable = [
        'case_id',
        'person_type',
        'name',
        'contact',
        'address',
        'identification',
        'notes',
        'created_by',
    ];

    public function case(): BelongsTo
    {
        return $this->belongsTo(PoliceCase::class, 'case_id');
    }

    public function statements(): HasMany
    {
        return $this->hasMany(Statement::class, 'person_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
