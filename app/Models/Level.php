<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $table = 'levels';

    protected $primaryKey = 'level';

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];
}
