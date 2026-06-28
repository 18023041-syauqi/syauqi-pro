@props([
    'expression' => 'neutral',  {{-- neutral | approval | push | concern | avatar | fullbody --}}
    'size' => 48,
    'round' => true,
])
@php
    $map = [
        'neutral'  => 'vale-neutral.png',
        'approval' => 'vale-approval.png',
        'push'     => 'vale-push.png',
        'concern'  => 'vale-concern.png',
        'avatar'   => 'vale-avatar.png',
        'fullbody' => 'vale-fullbody.png',
    ];
    $file = $map[$expression] ?? $map['neutral'];
    $src  = asset('images/vale/' . $file);
    $px   = (int) $size;
@endphp
<span
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center overflow-hidden bg-steel shrink-0']) }}
    style="width: {{ $px }}px; height: {{ $px }}px;
           border: var(--border-gold);
           border-radius: {{ $round ? 'var(--radius-full)' : 'var(--radius-md)' }};"
>
    <img src="{{ $src }}" alt="VALE"
         style="width: 100%; height: 100%; object-fit: cover;"
         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
    {{-- Fallback when the PNG isn't present yet --}}
    <span style="display:none; width:100%; height:100%; align-items:center; justify-content:center;
                 color: var(--color-gold); font-family: var(--font-display); font-weight:600;
                 font-size: {{ max(11, (int)($px * 0.42)) }}px;">V</span>
</span>
