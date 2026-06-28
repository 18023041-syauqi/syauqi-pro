@extends('layouts.app')

@section('content')
@php $editing = isset($task); @endphp
<div class="max-w-xl mx-auto space-y-5">

    <div class="flex items-center gap-2">
        <a href="{{ url()->previous() }}" class="btn-ghost p-1.5 rounded-md text-ash hover:text-blade"><i class="ti ti-arrow-left text-[20px]"></i></a>
        <h1 class="text-xl font-display text-blade tracking-wide">{{ $editing ? 'Edit task' : 'Task baru' }}</h1>
    </div>

    <form method="POST" action="{{ $editing ? route('tasks.update', $task) : route('tasks.store') }}" class="surface p-5 space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div>
            <label class="text-xs muted block mb-1.5" for="title">Judul task</label>
            <input id="title" name="title" type="text" class="input" required autofocus
                   value="{{ old('title', $task->title ?? '') }}"
                   placeholder="{{ app_content('task.add_placeholder', 'Task apa? Tulis natural aja…') }}">
            @error('title') <p class="text-xs text-danger-light mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-xs muted block mb-1.5" for="description">Catatan <span class="faint">(opsional)</span></label>
            <textarea id="description" name="description" rows="3" class="input">{{ old('description', $task->description ?? '') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs muted block mb-1.5" for="priority">Prioritas</label>
                <select id="priority" name="priority" class="input">
                    @foreach (['must-today' => 'Must today', 'if-can' => 'If can', 'waiting' => 'Waiting', 'someday' => 'Someday'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('priority', $task->priority ?? 'if-can') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs muted block mb-1.5" for="status">Status</label>
                <select id="status" name="status" class="input">
                    @foreach (['inbox' => 'Inbox', 'today' => 'Hari ini', 'in_progress' => 'Dikerjain'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('status', $task->status ?? 'inbox') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs muted block mb-1.5" for="due_date">Deadline <span class="faint">(opsional)</span></label>
                <input id="due_date" name="due_date" type="date" class="input" value="{{ old('due_date', isset($task->due_date) ? $task->due_date->toDateString() : '') }}">
            </div>
            <div>
                <label class="text-xs muted block mb-1.5" for="due_time">Jam <span class="faint">(opsional)</span></label>
                <input id="due_time" name="due_time" type="time" class="input" value="{{ old('due_time', isset($task->due_time) ? \Illuminate\Support\Str::of($task->due_time)->substr(0,5) : '') }}">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="text-xs muted block mb-1.5" for="energy_required">Energi dibutuhkan</label>
                <select id="energy_required" name="energy_required" class="input">
                    @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('energy_required', $task->energy_required ?? 'medium') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs muted block mb-1.5" for="estimated_minutes">Estimasi (menit)</label>
                <input id="estimated_minutes" name="estimated_minutes" type="number" min="1" max="1440" class="input" value="{{ old('estimated_minutes', $task->estimated_minutes ?? '') }}">
            </div>
        </div>

        @if ($categories->isNotEmpty())
            <div>
                <label class="text-xs muted block mb-1.5" for="category_id">Kategori</label>
                <select id="category_id" name="category_id" class="input">
                    <option value="">— tanpa kategori —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $task->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="flex items-center gap-2 pt-1">
            <button type="submit" class="btn btn-gold">{{ $editing ? 'Simpan' : 'Tambah task' }}</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
