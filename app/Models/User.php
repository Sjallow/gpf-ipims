<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Roles assigned to this user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)
            ->withPivot(['assigned_by', 'assigned_at']);
    }

    public function createdDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'created_by');
    }

    public function updatedDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'updated_by');
    }

    public function personnelProfile(): HasOne
    {
        return $this->hasOne(PersonnelProfile::class);
    }

    public function supervisoryAssignments(): HasMany
    {
        return $this->hasMany(CidSupervisoryAssignment::class);
    }

    /**
     * Check whether the user has a particular role.
     */
    public function hasRole(string $slug): bool
    {
        return $this->roles()
            ->where('roles.slug', $slug)
            ->exists();
    }

    /**
     * Check whether the user has a particular permission.
     */
    public function hasPermission(string $slug): bool
    {
        return $this->roles()
            ->whereHas('permissions', function ($query) use ($slug) {
                $query->where('permissions.slug', $slug);
            })
            ->exists();
    }
}
