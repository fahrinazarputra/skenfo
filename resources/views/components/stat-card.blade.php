@props([
    'label',
    'value',
    'subtitle' => null,
    'valueClass' => 'text-[#0A1931]',
    'iconBg' => 'bg-sky-50 text-sky-700',
])

<div class="rounded-xl border border-[#E2EBF3] bg-white p-5 shadow-2xs">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-medium text-slate-500">{{ $label }}</p>
            <div class="mt-2 flex items-baseline gap-2.5">
                <span class="font-tabular text-2xl font-bold tracking-tight {{ $valueClass }}">{{ $value }}</span>
                @if($subtitle)
                    <span class="text-xs text-slate-500">{{ $subtitle }}</span>
                @endif
            </div>
        </div>
        @if(isset($icon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $iconBg }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
