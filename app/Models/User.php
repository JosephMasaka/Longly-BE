<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',

        // Social লগins
        'google_id',
        'facebook_id',
        'x_id',
        'instagram_id',
        'provider',

        // SaaS fields
        'plan',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel auto-hashes
        'is_active' => 'boolean',
    ];

    /**
     * Check if user signed up via Google
     */
    public function isGoogleUser(): bool
    {
        return !is_null($this->google_id);
    }

    /**
     * Check if user signed up via Facebook
     */
    public function isFacebookUser(): bool
    {
        return !is_null($this->facebook_id);
    }

    /**
     * Check if user signed up via X (Twitter)
     */
    public function isXUser(): bool
    {
        return !is_null($this->x_id);
    }

    /**
     * Check if user signed up via Instagram
     */
    public function isInstagramUser(): bool
    {
        return !is_null($this->instagram_id);
    }

    /**
     * Check if user is on free plan
     */
    public function isFreePlan(): bool
    {
        return $this->plan === 'free';
    }

    /**
     * Check if user is on pro plan
     */
    public function isProPlan(): bool
    {
        return $this->plan === 'pro';
    }

    /**
     * Check if account is active
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Get user's avatar (fallback if null)
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($this->name);
    }
}