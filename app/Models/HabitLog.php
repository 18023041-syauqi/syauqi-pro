<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $table = 'habit_logs';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'log_date' => 'date:Y-m-d',
            'logged_at' => 'datetime',
        ];
    }

    public function habit()
    {
        return $this->belongsTo(Habit::class, 'habit_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
