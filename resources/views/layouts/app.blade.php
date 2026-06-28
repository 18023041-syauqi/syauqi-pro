<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SyauqiPro' }} — SyauqiPro</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Tabler Icons (outline webfont) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.11.0/dist/tabler-icons.min.css">

    {{-- Tailwind CDN — colour tokens point at the CSS variables in syauqi.css,
         so the design system stays the single source of truth. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        abyss: 'var(--color-abyss)',
                        void: 'var(--color-void)',
                        steel: 'var(--color-steel)',
                        mist: 'var(--color-mist)',
                        blade: 'var(--color-blade)',
                        ash: 'var(--color-ash)',
                        ghost: 'var(--color-ghost)',
                        gold: 'var(--color-gold)',
                        'gold-light': 'var(--color-gold-light)',
                        danger: 'var(--color-danger)',
                        'danger-light': 'var(--color-danger-light)',
                        success: 'var(--color-success)',
                        'success-light': 'var(--color-success-light)',
                        info: 'var(--color-info)',
                        'info-light': 'var(--color-info-light)',
                    },
                    fontFamily: {
                        display: ['Rajdhani', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/syauqi.css') }}">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('head')
</head>
<body class="bg-tactical" x-data="{ nav: false }">

<div class="min-h-screen flex">

    {{-- ===== Sidebar ===== --}}
    <aside
        class="fixed inset-y-0 left-0 z-40 w-64 bg-void border-r border-mist flex flex-col
               transition-transform md:translate-x-0"
        :class="nav ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
    >
        {{-- Brand --}}
        <div class="px-5 py-5 border-b border-mist">
            <div class="font-display text-xl text-blade tracking-wide">Syauqi<span class="text-gold">Pro</span></div>
            <div class="text-xs muted mt-1">Jiyuu dimulai dari sini.</div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-3">
            @php
                $items = [
                    ['route' => 'dashboard',   'icon' => 'ti-home',          'label' => 'Home',    'desc' => 'Command center'],
                    ['route' => 'brain-dump.index', 'icon' => 'ti-inbox',    'label' => 'Capture', 'desc' => 'Quick capture & brain dump'],
                    ['route' => 'tasks.index', 'icon' => 'ti-checkbox',      'label' => 'Tasks',   'desc' => 'Semua task & inbox'],
                    ['route' => 'habits.index','icon' => 'ti-flame',         'label' => 'Habits',  'desc' => 'Habit & streak'],
                    ['route' => 'focus.index', 'icon' => 'ti-brain',         'label' => 'Focus',   'desc' => 'Pomodoro & fokus'],
                    ['route' => 'progress.index','icon' => 'ti-chart-bar',   'label' => 'Review',  'desc' => 'Progress & mood'],
                    ['route' => 'rewards.index','icon' => 'ti-trophy',       'label' => 'Rewards', 'desc' => 'XP, level, badges'],
                    ['route' => 'settings.index','icon' => 'ti-settings',    'label' => 'Settings','desc' => 'Telegram & preferensi'],
                ];
            @endphp
            @foreach ($items as $item)
                @php
                    $exists = \Illuminate\Support\Facades\Route::has($item['route']);
                    $active = $exists && request()->routeIs(\Illuminate\Support\Str::before($item['route'], '.') . '*');
                @endphp
                <a href="{{ $exists ? route($item['route']) : '#' }}"
                   class="flex items-center gap-3 px-5 py-2.5 text-base transition
                          {{ $active ? 'text-blade' : 'text-ash hover:text-blade' }}
                          {{ $exists ? '' : 'opacity-40 pointer-events-none' }}"
                   style="{{ $active ? 'border-left: var(--border-accent-gold); background: var(--color-steel);' : 'border-left: 3px solid transparent;' }}">
                    <i class="ti {{ $item['icon'] }} text-[20px]"></i>
                    <span class="font-display">{{ $item['label'] }}</span>
                    @unless($exists)<span class="badge ml-auto text-[9px]">soon</span>@endunless
                </a>
            @endforeach
        </nav>

        {{-- VALE mini ---}}
        <div class="px-5 py-4 border-t border-mist flex items-center gap-3">
            <x-vale-avatar expression="neutral" size="40" />
            <div class="min-w-0">
                <div class="text-sm text-blade font-display leading-none">VALE</div>
                <div class="text-xs muted truncate">{{ $valeStatus ?? 'Sistem lo. Siap.' }}</div>
            </div>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}" class="px-5 pb-4">
            @csrf
            <button class="btn btn-ghost w-full justify-start text-sm" type="submit">
                <i class="ti ti-logout text-[18px]"></i> Keluar
            </button>
        </form>
    </aside>

    {{-- backdrop on mobile --}}
    <div x-show="nav" x-cloak @click="nav = false" class="fixed inset-0 z-30 bg-black/60 md:hidden"></div>

    {{-- ===== Main ===== --}}
    <div class="flex-1 md:ml-64 min-w-0 flex flex-col">

        {{-- Mobile top bar --}}
        <header class="md:hidden sticky top-0 z-20 flex items-center gap-3 px-4 py-3 bg-void border-b border-mist">
            <button @click="nav = true" class="btn-ghost p-2 rounded-md"><i class="ti ti-menu-2 text-[22px]"></i></button>
            <span class="font-display text-lg">Syauqi<span class="text-gold">Pro</span></span>
            @if (\Illuminate\Support\Facades\Route::has('emergency.index'))
                <a href="{{ route('emergency.index') }}" class="ml-auto badge badge-danger"><i class="ti ti-urgent"></i> Overwhelmed</a>
            @endif
        </header>

        <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6">
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
