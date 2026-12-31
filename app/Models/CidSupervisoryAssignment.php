<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CidSupervisoryAssignment extends Model
{
    protected $table = 'cid_supervisory_assignments';

    protected $fillable = [
        'user_id',
        'scope_type',
        'scope_id',
        'designation',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
