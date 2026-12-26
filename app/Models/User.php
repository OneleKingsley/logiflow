<?php

namespace App\Models;

use BackedEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'full_name', 'email', 'password', 'company_id', 'role', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function roleValue(): ?string
    {
        $role = $this->getAttribute('role');

        if ($role instanceof BackedEnum) {
            $role = $role->value;
        }

        if (! is_string($role) && ! is_int($role)) {
            return null;
        }

        $value = strtolower(trim((string) $role));

        return $value !== '' ? $value : null;
    }

    public function hasRole(string|BackedEnum $role): bool
    {
        $expected = $role instanceof BackedEnum ? $role->value : (string) $role;
        $expected = strtolower(trim($expected));

        return $this->roleValue() === $expected;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isStaff(): bool
    {
        return $this->hasRole('staff');
    }

    public function isRider(): bool
    {
        return $this->hasRole('rider');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}