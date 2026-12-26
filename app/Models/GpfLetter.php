<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpfLetter extends Model
{
    protected $fillable = [
        'reference_number', 'recipient', 'subject', 'letter_date', 'body',
        'prepared_by', 'signed_by', 'created_by',
    ];

    protected function casts(): array
    {
        return ['letter_date' => 'date'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
