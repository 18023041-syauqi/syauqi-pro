@extends('layouts.app')

@section('content')
<div class="space-y-5">

    {{-- Header: VALE greeting + date --}}
    <div class="flex items-start gap-3">
        <x-vale-avatar expression="{{ ($energy !== null && $energy <= 2) ? 'concern' : 'neutral' }}" :size="52" />
        <div class="min-w-0 flex-1">
            <div class="text-xs muted font-mono">{{ now(config('app.timezone'))->translatedFormat('l, d F Y') }}</div>
            <p class="text-md text-blade leading-snug mt-0.5">{{ $greeting }}</p>
            @if ($energy !== null)
                <div class="text-xs muted mt-1">Energi terakhir lo: <span class="text-gold font-mono">{{ $energy }}/5</span></div>
            @endif
        </div>
        @if (\Illuminate\Support\Facades\Route::has('emergency.index'))
            <a href="{{ route('emergency.index') }}" class="hidden md:inline-flex btn btn-danger py-2 px-3 text-sm shrink-0">
                <i class="ti ti-urgent text-[18px]"></i> Overwhelmed
            </a>
        @endif
    </div>

    {{-- Overdue banner --}}
    @if ($overdue > 0)
        <div class="surface px-4 py-3 flex items-center gap-3" style="border-left: var(--border-accent-danger);">
            <i class="ti ti-alert-triangle text-danger-light text-[20px]"></i>
            <div class="text-sm text-blade">Ada <span class="text-danger-light font-mono">{{ $overdue }}</span> task yang lewat deadline.</div>
            <a href="{{ route('tasks.index', ['filter' => 'all']) }}" class="ml-auto text-sm text-danger-light">Lihat →</a>
        </div>
    @endif

    {{-- Quick capture --}}
    @include('tasks.partials.quick-capture')

    {{-- Focus now --}}
    @if ($focusNow)
        <div class="surface p-5" style="border-left: var(--border-accent-gold); box-shadow: var(--shadow-gold);">
            <div class="text-xs text-gold font-display tracking-widest mb-2">▸ FOCUS NOW</div>
            <div class="text-xl text-blade font-display leading-tight">{{ $focusNow->title }}</div>
            <div class="flex items-center gap-2 flex-wrap mt-2">
                @if ($focusNow->category)<span class="badge"><i class="ti {{ $focusNow->category->icon ?? 'ti-folder' }}"></i> {{ $focusNow->category->name }}</span>@endif
                @if ($focusNow->estimated_minutes)<span class="badge font-mono"><i class="ti ti-clock"></i> Est. {{ $focusNow->estimated_minutes }} menit</span>@endif
                @if ($focusNow->priority === 'must-today')<span class="badge badge-danger">Must today</span>@endif
            </div>
        </div>
    @endif

    {{-- Today's targets --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-display text-blade tracking-wide">Today's targets</h2>
            <a href="{{ route('tasks.create') }}" class="btn-ghost text-sm text-ash hover:text-blade"><i class="ti ti-plus"></i> Tambah</a>
        </div>

        @forelse ($todayTasks as $task)
            <div class="mb-2">@include('tasks.partials.task-card', ['task' => $task])</div>
        @empty
            <div class="surface px-4 py-6 text-center">
                <i class="ti ti-coffee text-[28px] text-ghost"></i>
                <p class="muted mt-2 text-sm">{{ app_content('task.empty_today', 'Ga ada task hari ini.') }}</p>
                @if ($inboxCount > 0)
                    <a href="{{ route('tasks.index', ['filter' => 'inbox']) }}" class="text-sm text-info-light mt-2 inline-block">{{ $inboxCount }} di inbox menunggu diproses →</a>
                @endif
            </div>
        @endforelse
    </div>

    {{-- XP bar --}}
    <div class="surface p-4">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
                <i class="ti ti-trophy text-gold text-[18px]"></i>
                <span class="text-sm text-blade font-display">
                    Lv.{{ $level['current']->level ?? 1 }} · {{ $level['current']->title ?? 'Calon Engineer' }}
                </span>
            </div>
            <span class="text-xs muted font-mono">{{ $xp->total_xp ?? 0 }} XP</span>
        </div>
        <div class="xp-track"><div class="xp-fill" style="width: {{ $level['pct'] }}%"></div></div>
        @if ($level['next'])
            <div class="text-xs muted mt-1.5 font-mono">{{ $level['into'] }}/{{ $level['span'] }} ke Lv.{{ $level['next']->level }} — {{ $level['next']->title }}</div>
        @else
            <div class="text-xs text-gold mt-1.5">Level maksimal. {{ $level['current']->title ?? '' }}.</div>
        @endif
    </div>

    {{-- Fun fact --}}
    @if ($funFact)
        <div class="surface px-4 py-3">
            <div class="text-xs text-gold font-display tracking-widest mb-1"><i class="ti ti-bulb"></i> FUN FACT</div>
            <p class="text-sm muted leading-relaxed">{{ $funFact }}</p>
        </div>
    @endif
</div>

{{-- Refresh on capture/complete so lists stay in sync --}}
@push('scripts')
<script>
    window.addEventListener('task-captured', () => setTimeout(() => location.reload(), 900));
    window.addEventListener('task-completed', () => setTimeout(() => location.reload(), 1400));
</script>
@endpush
@endsection
