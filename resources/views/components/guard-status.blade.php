@props(['status'])

@php
    $map = [
        'Patrolling' => ['text-emerald-400', 'check-circle-2'],
        'Responding to Alert' => ['text-amber-400', 'alert-triangle'],
        'Stationary' => ['text-sky-400', 'shield-check'],
        'On Break' => ['text-rose-400', 'pause-circle'],
        'Off Duty' => ['text-slate-400', 'clock'],
    ];
    [$color, $icon] = $map[$status] ?? ['text-slate-400', 'clock'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 text-xs font-medium {$color} whitespace-nowrap"]) }}>
    <i data-lucide="{{ $icon }}" class="w-3.5 h-3.5 shrink-0"></i>
    <span>{{ $status }}</span>
</span>
