<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Internal JSON API used by Alpine.js for no-reload interactions.
 */
class TaskApiController extends Controller
{
    /** Quick capture — everything lands in the inbox. */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'    => ['required', 'string', 'max:500'],
            'priority' => ['nullable', 'in:must-today,if-can,someday,waiting'],
            'status'   => ['nullable', 'in:inbox,today'],
        ]);

        $task = Task::create([
            'user_id'  => Auth::id(),
            'title'    => trim($data['title']),
            'status'   => $data['status'] ?? 'inbox',
            'priority' => $data['priority'] ?? 'if-can',
        ]);

        return response()->json([
            'ok'      => true,
            'task'    => $this->present($task),
            'message' => app_content_random('task.add_misc') ?? 'Ditambah.',
        ], 201);
    }

    /** Mark complete + return the right celebration copy (XP accounting lands in Phase 5). */
    public function complete(Task $task): JsonResponse
    {
        $this->authorize($task);

        $now      = Carbon::now(config('app.timezone'));
        $wasEarly = $task->due_date && $now->lt(Carbon::parse($task->due_date->toDateString() . ' 23:59:59'));

        $task->update([
            'status'         => 'done',
            'completed_at'   => $now,
            'completed_date' => $now->toDateString(),
        ]);

        $key = match (true) {
            $task->priority === 'must-today' => 'task.complete_must_today',
            $wasEarly                        => 'task.complete_early',
            default                          => 'task.complete',
        };

        return response()->json([
            'ok'      => true,
            'task'    => $this->present($task),
            'message' => app_content_random($key) ?? 'Done!',
            'celebrate' => true,
        ]);
    }

    /** Snooze to H+1 / H+3 / next week. */
    public function snooze(Request $request, Task $task): JsonResponse
    {
        $this->authorize($task);

        $data = $request->validate([
            'until' => ['required', 'in:tomorrow,3days,nextweek'],
        ]);

        $now   = Carbon::now(config('app.timezone'));
        $until = match ($data['until']) {
            'tomorrow' => $now->copy()->addDay(),
            '3days'    => $now->copy()->addDays(3),
            'nextweek' => $now->copy()->addWeek(),
        };

        $task->update([
            'snoozed_until' => $until,
            'due_date'      => $until->toDateString(),
            'status'        => $task->status === 'done' ? 'today' : $task->status,
        ]);

        return response()->json([
            'ok'      => true,
            'task'    => $this->present($task),
            'message' => 'Digeser ke ' . $until->translatedFormat('l, d M'),
        ]);
    }

    private function present(Task $task): array
    {
        return [
            'id'       => $task->id,
            'title'    => $task->title,
            'status'   => $task->status,
            'priority' => $task->priority,
            'due_date' => $task->due_date?->toDateString(),
        ];
    }

    private function authorize(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }
}
