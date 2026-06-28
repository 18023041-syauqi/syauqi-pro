<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyReview extends Model
{
    protected $table = 'weekly_reviews';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'week_start' => 'date:Y-m-d',
            'week_end' => 'date:Y-m-d',
            'best_day' => 'date:Y-m-d',
            'hardest_day' => 'date:Y-m-d',
            'mood_avg_energy' => 'decimal:1',
            'sent_via_telegram' => 'boolean',
            'sent_at' => 'datetime',
            'created_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
