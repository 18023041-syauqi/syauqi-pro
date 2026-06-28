<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyInstruction extends Model
{
    protected $table = 'emergency_instructions';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
