<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySnapshot extends Model
{
    protected $table = 'weekly_snapshots';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'week_start' => 'date:Y-m-d',
            'week_end' => 'date:Y-m-d',
            'tasks_completion_rate' => 'decimal:2',
            'habits_completion_pct' => 'decimal:2',
            'mood_avg_energy' => 'decimal:1',
            'xp_delta_pct' => 'decimal:2',
            'most_productive_day' => 'date:Y-m-d',
            'most_productive_day_score' => 'decimal:2',
            'hardest_day' => 'date:Y-m-d',
            'hardest_day_score' => 'decimal:2',
            'week_score' => 'decimal:2',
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
