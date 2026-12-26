<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicVisit extends Model
{
    protected $fillable = [
        'medic_patient_id', 'visited_at', 'visit_type', 'status', 'complaint', 'diagnosis',
        'treatment', 'prescription', 'notes', 'attending_user_id', 'created_by',
    ];

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(MedicPatient::class, 'medic_patient_id');
    }
}
