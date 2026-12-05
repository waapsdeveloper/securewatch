@props(['severity'])

@php
    $map = [
        'Critical' => ['bg-rose-500/15 text-rose-400 border-rose-500/30', 'shield-alert'],
        'Alert' => ['bg-amber-500/15 text-amber-400 border-amber-500/30', 'alert-triangle'],
        'Advisory' => ['bg-sky-500/15 text-sky-400 border-sky-500/30', 'check-circle-2'],
    ];
    [$color, $icon] = $map[$severity] ?? ['bg-sky-500/15 text-sky-400 border-sky-500/30', 'check-circle-2'];
@endphp

<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-xs font-medium border whitespace-nowrap {{ $color }}">
    <i data-lucide="{{ $icon }}" class="w-3 h-3 shrink-0"></i>
    <span>{{ $severity }}</span>
</span>
