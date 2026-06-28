<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /** Allowed task filters mapped to a human label. */
    private const FILTERS = [
        'today'   => 'Hari ini',
        'inbox'   => 'Inbox',
        'week'    => 'Minggu ini',
        'someday' => 'Someday',
        'done'    => 'Selesai',
        'all'     => 'Semua',
    ];

    public function index(Request $request)
    {
        $user   = Auth::user();
        $filter = $request->query('filter', 'all');
        $filter = array_key_exists($filter, self::FILTERS) ? $filter : 'all';
        $today  = today(config('app.timezone'))->toDateString();

        $query = Task::where('user_id', $user->id)
            ->with('category')
            ->whereNotIn('status', ['archived']);

        match ($filter) {
            'today'   => $query->where(fn ($q) => $q->whereIn('status', ['today', 'in_progress'])
                                                    ->orWhereDate('due_date', $today)),
            'inbox'   => $query->where('status', 'inbox'),
            'week'    => $query->whereBetween('due_date', [$today, today(config('app.timezone'))->addDays(7)->toDateString()]),
            'someday' => $query->where('priority', 'someday'),
            'done'    => $query->where('status', 'done'),
            default   => $query->whereNotIn('status', ['done', 'cancelled']),
        };

        $tasks = $query
            ->orderByRaw("CASE status WHEN 'in_progress' THEN 0 WHEN 'today' THEN 1 WHEN 'inbox' THEN 2 ELSE 3 END")
            ->orderByRaw("CASE priority WHEN 'must-today' THEN 0 WHEN 'if-can' THEN 1 WHEN 'waiting' THEN 2 ELSE 3 END")
            ->orderByDesc('is_pinned')
            ->latest('created_at')
            ->get();

        return view('tasks.index', [
            'title'   => 'Tasks',
            'tasks'   => $tasks,
            'filter'  => $filter,
            'filters' => self::FILTERS,
        ]);
    }

    public function create()
    {
        return view('tasks.create', [
            'title'      => 'Task baru',
            'categories' => Auth::user()->categories()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        $data['status'] ??= 'inbox';

        Task::create($data);

        return redirect()->route('tasks.index', ['filter' => 'today'])
            ->with('flash', app_content_random('task.add_misc') ?? 'Task ditambah.');
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);

        return view('tasks.create', [
            'title'      => 'Edit task',
            'task'       => $task,
            'categories' => Auth::user()->categories()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);
        $task->update($this->validated($request));

        return redirect()->route('tasks.index')->with('flash', 'Task diupdate.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('tasks.index')->with('flash', 'Task dihapus.');
    }

    /** Shared validation for store/update. */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title'             => ['required', 'string', 'max:500'],
            'description'       => ['nullable', 'string'],
            'category_id'       => ['nullable', 'integer', 'exists:categories,id'],
            'status'            => ['nullable', 'in:inbox,today,in_progress,done,cancelled,archived'],
            'priority'          => ['nullable', 'in:must-today,if-can,someday,waiting'],
            'due_date'          => ['nullable', 'date'],
            'due_time'          => ['nullable', 'date_format:H:i'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'energy_required'   => ['nullable', 'in:low,medium,high'],
        ]);
    }

    private function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }
}
