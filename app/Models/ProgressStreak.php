<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressStreak extends Model
{
    protected $table = 'progress_streaks';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'last_active_date' => 'date:Y-m-d',
            'streak_started_at' => 'date:Y-m-d',
            'longest_started_at' => 'date:Y-m-d',
            'longest_ended_at' => 'date:Y-m-d',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
