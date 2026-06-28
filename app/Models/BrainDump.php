<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrainDump extends Model
{
    protected $table = 'brain_dumps';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_processed' => 'boolean',
            'processed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
