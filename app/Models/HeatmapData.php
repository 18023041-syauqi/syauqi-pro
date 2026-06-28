<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeatmapData extends Model
{
    protected $table = 'heatmap_data';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date:Y-m-d',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
