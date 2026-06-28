<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityFeed extends Model
{
    protected $table = 'activity_feed';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'event_at' => 'datetime',
            'event_date' => 'date:Y-m-d',
            'is_highlight' => 'boolean',
            'meta' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
