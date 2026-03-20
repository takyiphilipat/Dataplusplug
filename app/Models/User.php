<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'password',
        'is_admin',
        'is_agent',
        'avatar',
        'otp',
        'otp_expires_at',
        'email_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_agent' => 'boolean',
            'otp_expires_at' => 'datetime',
            'email_verified' => 'boolean',

        ];
    }

    /**
     * Control access to Filament panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->is_admin === true;
        }
        
        if ($panel->getId() === 'agent') {
            return $this->is_agent === true && $this->agent()->exists();
        }
        
        return false;
    }

    /**
     * Relationships
     */
    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    public function isAgent(): bool
    {
        return $this->is_agent === true && $this->agent()->exists();
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Generate avatar initials dynamically (no DB column needed)
     */
    public function getAvatarInitialsAttribute(): string
    {
        $firstInitial = $this->first_name ? strtoupper(substr($this->first_name, 0, 1)) : '';
        $lastInitial  = $this->last_name ? strtoupper(substr($this->last_name, 0, 1)) : '';

        return $firstInitial . $lastInitial;
    }
}
