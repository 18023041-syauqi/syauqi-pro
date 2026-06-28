<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class MoodCheckin extends Model
{
    protected $table = 'mood_checkins';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
            'check_date' => 'date:Y-m-d',
            'energy_rolling_avg_7d' => 'decimal:1',
            'is_emergency' => 'boolean',
        ];
    }

    /**
     * SET column stored as comma-separated string; expose as array.
     */
    protected function moodType(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value === null || $value === '' ? [] : explode(',', $value),
            set: fn ($value) => is_array($value) ? implode(',', $value) : $value,
        );
    }

    protected function physicalState(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value === null || $value === '' ? [] : explode(',', $value),
            set: fn ($value) => is_array($value) ? implode(',', $value) : $value,
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
