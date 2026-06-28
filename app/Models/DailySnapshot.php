<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySnapshot extends Model
{
    protected $table = 'daily_snapshots';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'snapshot_date' => 'date:Y-m-d',
            'habits_completion_pct' => 'decimal:2',
            'routine_avg_completion_pct' => 'decimal:2',
            'mood_avg_energy' => 'decimal:1',
            'day_score' => 'decimal:2',
            'is_rest_day' => 'boolean',
            'generated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
