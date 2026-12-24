<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'country', 'phone', 'is_active', 'date_of_birth', 'client_category', 'google_id', 'facebook_id', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'date_of_birth' => 'date',
        ];
    }

    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermission::class);
    }

    public function canAccessModule(string $module): bool
    {
        if ($this->role === 'admin') return true;

        // Legacy 'leaves' access is retained as request-only access, never management access.
        if ($module === 'leaves_request') {
            $explicit = $this->permissionOverrides()->where('module', 'leaves_request')->value('allowed');
            if ($explicit !== null) return (bool) $explicit;
            $legacy = $this->permissionOverrides()->where('module', 'leaves')->value('allowed');
            if ($legacy !== null) return (bool) $legacy;
            return (bool) (RolePermission::where('role', $this->role)->where('module', 'leaves_request')->value('allowed')
                ?? RolePermission::where('role', $this->role)->where('module', 'leaves')->value('allowed') ?? false);
        }

        $override = $this->permissionOverrides()->where('module', $module)->value('allowed');
        if ($override !== null) return (bool) $override;

        return (bool) (RolePermission::where('role', $this->role)
            ->where('module', $module)->value('allowed') ?? false);
    }
}
