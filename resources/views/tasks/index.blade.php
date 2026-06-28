@extends('layouts.app')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <h1 class="text-xl font-display text-blade tracking-wide">Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-gold py-2 px-3 text-sm"><i class="ti ti-plus text-[18px]"></i> Task baru</a>
    </div>

    @if (session('flash'))
        <div class="surface px-4 py-2.5 text-sm text-success-light" style="border-left: var(--border-accent-success);">{{ session('flash') }}</div>
    @endif

    @include('tasks.partials.quick-capture')

    {{-- Filter chips --}}
    <div class="flex items-center gap-2 flex-wrap">
        @foreach ($filters as $key => $label)
            <a href="{{ route('tasks.index', ['filter' => $key]) }}"
               class="badge {{ $filter === $key ? 'badge-gold' : '' }}"
               style="{{ $filter === $key ? 'background: var(--color-steel);' : '' }} cursor: pointer; padding: 5px 12px;">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- List --}}
    <div class="space-y-2">
        @forelse ($tasks as $task)
            @include('tasks.partials.task-card', ['task' => $task])
        @empty
            <div class="surface px-4 py-8 text-center">
                <i class="ti ti-inbox text-[28px] text-ghost"></i>
                <p class="muted mt-2 text-sm">
                    @if ($filter === 'inbox')
                        {{ app_content('task.empty_inbox', 'Inbox bersih. Otak lo lagi ringan.') }}
                    @elseif ($filter === 'done')
                        Belum ada yang selesai di sini.
                    @else
                        {{ app_content('task.empty_today', 'Ga ada task. Lo bisa tambah, atau nikmatin aja.') }}
                    @endif
                </p>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    window.addEventListener('task-captured', () => setTimeout(() => location.reload(), 900));
</script>
@endpush
@endsection
