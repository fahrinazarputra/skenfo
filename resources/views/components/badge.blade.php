@props([
    'variant' => 'slate',
])

@php
    $classes = match ($variant) {
        'navy' => 'bg-[#0A1931] text-white',
        'blue' => 'bg-sky-50 text-sky-700 border border-sky-200/70',
        'green' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/70',
        'amber' => 'bg-amber-50 text-amber-700 border border-amber-200/70',
        'red' => 'bg-rose-50 text-rose-700 border border-rose-200/70',
        default => 'bg-slate-100 text-slate-600 border border-slate-200/70',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
