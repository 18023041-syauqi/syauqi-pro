<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
            'start_date' => 'date:Y-m-d',
            'recurrence_end_date' => 'date:Y-m-d',
            'completed_date' => 'date:Y-m-d',
            'is_recurring' => 'boolean',
            'is_quick_win' => 'boolean',
            'is_pinned' => 'boolean',
            'is_private' => 'boolean',
            'completed_at' => 'datetime',
            'snoozed_until' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function template()
    {
        return $this->belongsTo(TaskTemplate::class, 'template_id');
    }

    public function parent()
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Task::class, 'parent_task_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'task_tags', 'task_id', 'tag_id');
    }

    public function focusSessions()
    {
        return $this->hasMany(FocusSession::class, 'task_id');
    }
}
