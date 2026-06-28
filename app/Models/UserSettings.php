<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSettings extends Model
{
    protected $table = 'user_settings';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'telegram_enabled' => 'boolean',
            'mood_check_enabled' => 'boolean',
            'mood_check_interval_hours' => 'decimal:1',
            'time_blindness_enabled' => 'boolean',
            'show_xp_bar' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
