<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonnelDocument extends Model
{
    protected $fillable = [
        'personnel_profile_id',
        'document_type',
        'title',
        'original_name',
        'disk',
        'path',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function personnelProfile(): BelongsTo
    {
        return $this->belongsTo(PersonnelProfile::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
