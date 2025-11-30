<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'receives_email_notifications',
        'phone_number',
        'department',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'receives_email_notifications' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Accessor to derive 'is_admin' status from the 'role' attribute.
    public function getIsAdminAttribute(): bool
    {
        return $this->attributes['role'] === 'admin';
    }

    // Mutator for 'role'
    public function setRoleAttribute($value)
    {
        $this->attributes['role'] = $value;
    }

    // Accessor to get the full URL of the profile photo.
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (!$this->profile_photo_path) {
            return null;
        }
        
        // This relies on the 'php artisan storage:link' command being run.
        return asset('storage/' . $this->profile_photo_path);
    }

    // Relationships
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'user_id');
    } 

    public function accessories(): HasMany
    {
        return $this->hasMany(Accessory::class, 'user_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class, 'user_id');
    }
}