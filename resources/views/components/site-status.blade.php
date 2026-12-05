@props(['status'])

@php
    $map = [
        'Secure' => ['bg-emerald-500/15 text-emerald-400 border-emerald-500/25', 'shield-check'],
        'Active' => ['bg-sky-500/15 text-sky-400 border-sky-500/25', 'check-circle-2'],
        'Alert' => ['bg-amber-500/15 text-amber-400 border-amber-500/25', 'alert-triangle'],
        'Critical' => ['bg-rose-500/15 text-rose-400 border-rose-500/25', 'shield-alert'],
        'Standby' => ['bg-slate-500/15 text-slate-400 border-slate-500/25', 'clock'],
    ];
    [$color, $icon] = $map[$status] ?? ['bg-slate-500/15 text-slate-400 border-slate-500/25', 'clock'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-medium border whitespace-nowrap {$color}"]) }}>
    <i data-lucide="{{ $icon }}" class="w-3 h-3 shrink-0"></i>
    <span>{{ $status }}</span>
</span>
