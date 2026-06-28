<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateStep extends Model
{
    protected $table = 'template_steps';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_optional' => 'boolean',
        ];
    }

    public function template()
    {
        return $this->belongsTo(TaskTemplate::class, 'template_id');
    }

    public function parent()
    {
        return $this->belongsTo(TemplateStep::class, 'parent_step_id');
    }

    public function children()
    {
        return $this->hasMany(TemplateStep::class, 'parent_step_id');
    }
}
