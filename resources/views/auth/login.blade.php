<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SyauqiPro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@400;500&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.11.0/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/syauqi.css') }}">
</head>
<body class="bg-tactical">
<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-0 surface overflow-hidden" style="border-radius: var(--radius-lg);">

        {{-- Left: VALE + headline --}}
        <div class="hidden md:flex flex-col justify-between p-8" style="background: var(--color-abyss); border-right: var(--border-default);">
            <div class="flex items-center gap-3">
                <x-vale-avatar expression="neutral" :size="44" />
                <div>
                    <div class="font-display text-lg text-blade leading-none">VALE</div>
                    <div class="text-xs muted">Vanguard Accountability & Life Engine</div>
                </div>
            </div>
            <div>
                <div class="font-display text-2xl text-blade leading-tight">{{ $headline }}</div>
                <p class="muted mt-3 text-base">{{ $subtext }}</p>
            </div>
            <div class="text-xs faint">SyauqiPro — Jiyuu dimulai dari sini.</div>
        </div>

        {{-- Right: form --}}
        <div class="p-8 flex flex-col justify-center" style="background: var(--color-void);">
            <div class="md:hidden mb-6 font-display text-2xl">Syauqi<span class="text-gold">Pro</span></div>

            <h1 class="font-display text-xl text-blade">Masuk</h1>
            <p class="muted text-sm mt-1">{{ $form_tagline }}</p>

            @if ($errors->any())
                <div class="mt-4 px-4 py-3 text-sm" style="border: var(--border-accent-danger); background: var(--color-steel); border-radius: var(--radius-md); color: var(--color-danger-light);">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="text-xs muted block mb-1.5" for="username">Username</label>
                    <input id="username" name="username" type="text" class="input" autofocus
                           value="{{ old('username') }}" autocomplete="username" required>
                </div>
                <div>
                    <label class="text-xs muted block mb-1.5" for="password">Password</label>
                    <input id="password" name="password" type="password" class="input"
                           autocomplete="current-password" required>
                </div>
                <label class="flex items-center gap-2 text-sm muted cursor-pointer select-none">
                    <input type="checkbox" name="remember" value="1" class="accent-[var(--color-gold)]">
                    Ingat saya di perangkat ini
                </label>
                <button type="submit" class="btn btn-gold w-full">
                    Masuk <i class="ti ti-arrow-right text-[18px]"></i>
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
