<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlySnapshot extends Model
{
    protected $table = 'monthly_snapshots';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'month_start' => 'date:Y-m-d',
            'month_end' => 'date:Y-m-d',
            'avg_daily_tasks_completed' => 'decimal:2',
            'habits_summary' => 'array',
            'habits_avg_completion_pct' => 'decimal:2',
            'avg_daily_focus_minutes' => 'decimal:2',
            'mood_avg_energy' => 'decimal:1',
            'xp_delta_pct' => 'decimal:2',
            'longest_task_streak_start' => 'date:Y-m-d',
            'longest_task_streak_end' => 'date:Y-m-d',
            'best_week_start' => 'date:Y-m-d',
            'best_week_score' => 'decimal:2',
            'hardest_week_start' => 'date:Y-m-d',
            'hardest_week_score' => 'decimal:2',
            'month_score' => 'decimal:2',
            'generated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function topCategory()
    {
        return $this->belongsTo(Category::class, 'top_category_id');
    }
}
