<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $table = 'achievements';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_secret' => 'boolean',
        ];
    }

    public function userAchievements()
    {
        return $this->hasMany(UserAchievement::class, 'achievement_id');
    }
}
