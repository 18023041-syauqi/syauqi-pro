<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * SyauqiPro — single user.
 *
 * Auth identifier is `username`; the password hash lives in `password_hash`
 * (mirrors adhd_assistant_schema.sql), so we override getAuthPassword().
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Auth uses `password_hash`, not the conventional `password` column.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    // ---- Relationships ---------------------------------------------------

    public function settings(): HasOne
    {
        return $this->hasOne(UserSettings::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function xp(): HasOne
    {
        return $this->hasOne(UserXp::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function habits(): HasMany
    {
        return $this->hasMany(Habit::class);
    }

    public function routines(): HasMany
    {
        return $this->hasMany(Routine::class);
    }

    public function moodCheckins(): HasMany
    {
        return $this->hasMany(MoodCheckin::class);
    }

    public function brainDumps(): HasMany
    {
        return $this->hasMany(BrainDump::class);
    }

    public function focusSessions(): HasMany
    {
        return $this->hasMany(FocusSession::class);
    }
}
