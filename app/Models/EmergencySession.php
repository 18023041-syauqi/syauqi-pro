<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencySession extends Model
{
    protected $table = 'emergency_sessions';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'triggered_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function moodCheckin()
    {
        return $this->belongsTo(MoodCheckin::class, 'mood_checkin_id');
    }
}
