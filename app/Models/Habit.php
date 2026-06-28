<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $table = 'habits';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'streak_updated_date' => 'date:Y-m-d',
            'is_active' => 'boolean',
            'is_archived' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function logs()
    {
        return $this->hasMany(HabitLog::class, 'habit_id');
    }

    public function after()
    {
        return $this->belongsTo(Habit::class, 'after_habit_id');
    }
}
