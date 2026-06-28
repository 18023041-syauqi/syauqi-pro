<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\MoodCheckin;
use App\Models\Task;
use App\Models\UserXp;
use App\Support\Vale;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $today = today(config('app.timezone'))->toDateString();

        // Latest mood energy today (drives low-energy mode).
        $latestMood = MoodCheckin::where('user_id', $user->id)
            ->orderByDesc('checked_at')
            ->first();
        $energy = $latestMood?->energy_level;

        // Today's targets: explicitly today / in progress, or due today.
        $limit = (int) ($user->settings->focus_task_limit ?? 5);

        $todayTasks = Task::where('user_id', $user->id)
            ->whereIn('status', ['today', 'in_progress'])
            ->orWhere(function ($q) use ($user, $today) {
                $q->where('user_id', $user->id)
                    ->whereIn('status', ['inbox'])
                    ->whereDate('due_date', $today);
            })
            ->orderByRaw("CASE priority WHEN 'must-today' THEN 0 WHEN 'if-can' THEN 1 WHEN 'waiting' THEN 2 ELSE 3 END")
            ->orderByRaw('due_time IS NULL')
            ->orderBy('due_time')
            ->limit($limit)
            ->get();

        // When energy is low, surface only low-energy tasks.
        if ($energy !== null && $energy <= 2) {
            $lowOnly = $todayTasks->where('energy_required', 'low');
            if ($lowOnly->isNotEmpty()) {
                $todayTasks = $lowOnly->values();
            }
        }

        $focusNow = $todayTasks->firstWhere('priority', 'must-today') ?? $todayTasks->first();

        $overdue = Task::where('user_id', $user->id)
            ->whereNotIn('status', ['done', 'cancelled', 'archived'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today)
            ->count();

        $inboxCount = Task::where('user_id', $user->id)->where('status', 'inbox')->count();

        // XP / level.
        $xp    = UserXp::find($user->id);
        $level = $this->levelFor($xp?->total_xp ?? 0);

        return view('dashboard.index', [
            'title'      => 'Home',
            'greeting'   => Vale::greeting(),
            'valeStatus' => Vale::status($energy, $overdue, $todayTasks->count()),
            'energy'     => $energy,
            'todayTasks' => $todayTasks,
            'focusNow'   => $focusNow,
            'overdue'    => $overdue,
            'inboxCount' => $inboxCount,
            'xp'         => $xp,
            'level'      => $level,
            'funFact'    => app_content('fun_facts') ? app_content('fun_facts')[(int) date('z') % count(app_content('fun_facts'))] : null,
        ]);
    }

    /**
     * Resolve the current + next level for an XP total.
     *
     * @return array{current: ?Level, next: ?Level, into: int, span: int, pct: float}
     */
    private function levelFor(int $totalXp): array
    {
        $levels = Level::orderBy('xp_required')->get();
        if ($levels->isEmpty()) {
            return ['current' => null, 'next' => null, 'into' => $totalXp, 'span' => 0, 'pct' => 0.0];
        }

        $current = $levels->last(fn ($l) => $totalXp >= $l->xp_required) ?? $levels->first();
        $next    = $levels->first(fn ($l) => $l->xp_required > $totalXp);

        $base = $current->xp_required;
        $into = $totalXp - $base;
        $span = $next ? ($next->xp_required - $base) : 0;
        $pct  = $span > 0 ? min(100, round($into / $span * 100, 1)) : 100;

        return compact('current', 'next', 'into', 'span', 'pct');
    }
}
