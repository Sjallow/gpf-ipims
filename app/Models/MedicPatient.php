<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicPatient extends Model
{
    protected $fillable = [
        'personnel_profile_id', 'patient_number', 'name', 'date_of_birth', 'sex',
        'telephone', 'address', 'allergies', 'medical_notes', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['date_of_birth' => 'date'];
    }

    public function personnelProfile(): BelongsTo
    {
        return $this->belongsTo(PersonnelProfile::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(MedicVisit::class);
    }
}
