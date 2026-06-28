{{--
    Single task card. @include('tasks.partials.task-card', ['task' => $task])
    Handles complete + snooze via AJAX with a one-shot glitch celebration.
--}}
@php
    $priorityBadge = [
        'must-today' => ['label' => 'Must today', 'class' => 'badge-danger'],
        'if-can'     => ['label' => 'If can',     'class' => 'badge'],
        'waiting'    => ['label' => 'Waiting',    'class' => 'badge-info'],
        'someday'    => ['label' => 'Someday',    'class' => 'badge'],
    ][$task->priority] ?? ['label' => $task->priority, 'class' => 'badge'];

    $isDone    = $task->status === 'done';
    $isOverdue = ! $isDone && $task->due_date && $task->due_date->isPast() && ! $task->due_date->isToday();
@endphp
<div
    x-data="taskCard({ id: {{ $task->id }}, done: {{ $isDone ? 'true' : 'false' }} })"
    x-show="!removed"
    x-transition.opacity
    class="card"
    :class="done ? 'card--done' : '{{ $isOverdue ? 'card--overdue' : '' }}'"
>
    <div class="flex items-start gap-3">
        {{-- Complete toggle --}}
        <button
            @click="complete()"
            :disabled="done || busy"
            class="mt-0.5 shrink-0 transition"
            :class="done ? 'text-success' : 'text-ash hover:text-gold'"
            title="Tandai selesai"
        >
            <i class="ti text-[22px]" :class="done ? 'ti-circle-check-filled' : 'ti-circle'"></i>
        </button>

        <div class="min-w-0 flex-1">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-base text-blade" :class="done && 'line-through opacity-60'" x-ref="title">{{ $task->title }}</span>
                @if ($task->is_pinned)<i class="ti ti-pin-filled text-gold text-[14px]"></i>@endif
            </div>

            <div class="flex items-center gap-2 flex-wrap mt-1.5">
                <span class="{{ $priorityBadge['class'] }}">{{ $priorityBadge['label'] }}</span>
                @if ($task->category)
                    <span class="badge"><i class="ti {{ $task->category->icon ?? 'ti-folder' }}"></i> {{ $task->category->name }}</span>
                @endif
                @if ($task->estimated_minutes)
                    <span class="badge font-mono"><i class="ti ti-clock"></i> {{ $task->estimated_minutes }}m</span>
                @endif
                @if ($task->due_date)
                    <span class="badge {{ $isOverdue ? 'badge-danger' : '' }}">
                        <i class="ti ti-calendar"></i> {{ $task->due_date->translatedFormat('d M') }}{{ $task->due_time ? ' · ' . \Illuminate\Support\Str::of($task->due_time)->substr(0,5) : '' }}
                    </span>
                @endif
            </div>

            <p x-show="msg" x-cloak x-transition class="text-sm text-success-light mt-2" x-text="msg"></p>
        </div>

        {{-- Actions --}}
        <div class="shrink-0 relative" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open" class="btn-ghost p-1.5 rounded-md text-ash hover:text-blade"><i class="ti ti-dots text-[18px]"></i></button>
            <div x-show="open" x-cloak x-transition class="absolute right-0 mt-1 z-10 w-44 surface p-1" style="box-shadow: var(--shadow-modal);">
                <a href="{{ route('tasks.edit', $task) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-ash hover:text-blade rounded"><i class="ti ti-pencil"></i> Edit</a>
                <button @click="snooze('tomorrow'); open=false" class="w-full text-left flex items-center gap-2 px-3 py-2 text-sm text-ash hover:text-blade rounded"><i class="ti ti-clock-pause"></i> Geser besok</button>
                <button @click="snooze('3days'); open=false" class="w-full text-left flex items-center gap-2 px-3 py-2 text-sm text-ash hover:text-blade rounded"><i class="ti ti-clock-pause"></i> Geser H+3</button>
                <button @click="snooze('nextweek'); open=false" class="w-full text-left flex items-center gap-2 px-3 py-2 text-sm text-ash hover:text-blade rounded"><i class="ti ti-clock-pause"></i> Minggu depan</button>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" @submit.prevent="if(confirm('Hapus task ini?')) $el.submit()">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 text-sm text-danger-light hover:bg-steel rounded"><i class="ti ti-trash"></i> Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function taskCard(init) {
    return {
        id: init.id,
        done: init.done,
        busy: false,
        removed: false,
        msg: '',
        _csrf() { return document.querySelector('meta[name=csrf-token]').content; },
        async complete() {
            if (this.done || this.busy) return;
            this.busy = true;
            try {
                const res = await fetch(`/api/tasks/${this.id}/complete`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() },
                });
                const data = await res.json();
                if (data.ok) {
                    this.done = true;
                    this.msg = data.message;
                    if (this.$refs.title) {
                        this.$refs.title.classList.add('glitch-once');
                        setTimeout(() => this.$refs.title?.classList.remove('glitch-once'), 500);
                    }
                    window.dispatchEvent(new CustomEvent('task-completed', { detail: { id: this.id } }));
                }
            } finally { this.busy = false; }
        },
        async snooze(until) {
            if (this.busy) return;
            this.busy = true;
            try {
                const res = await fetch(`/api/tasks/${this.id}/snooze`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this._csrf() },
                    body: JSON.stringify({ until }),
                });
                const data = await res.json();
                if (data.ok) {
                    this.msg = data.message;
                    setTimeout(() => this.removed = true, 600);
                }
            } finally { this.busy = false; }
        },
    };
}
</script>
@endpush
@endonce
