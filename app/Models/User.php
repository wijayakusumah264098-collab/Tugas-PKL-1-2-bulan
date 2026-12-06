<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'role', 'unit_kerja', 'password', 'profile_photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is CS (Customer Service).
     */
    public function isCS(): bool
    {
        return strtoupper($this->role) === 'CS';
    }

    /**
     * Check if user is SUPERVISOR (or administrator).
     */
    public function isSupervisor(): bool
    {
        return in_array(strtoupper($this->role), ['SUPERVISOR', 'SUPER ADMINISTRATOR']);
    }

    /**
     * Check if user is SUPER ADMINISTRATOR with cross-unit access.
     */
    public function isSuperAdmin(): bool
    {
        return strtoupper((string) $this->role) === 'SUPER ADMINISTRATOR';
    }

    /**
     * Check if user's data visibility and actions are scoped to a work unit.
     */
    public function hasUnitScope(): bool
    {
        return !$this->isSuperAdmin() && !empty($this->unit_kerja);
    }
}
