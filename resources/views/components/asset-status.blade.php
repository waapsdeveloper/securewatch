@props(['status', 'time' => null])

@if ($status === 'Checked Out')
    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-200 tabular-nums whitespace-nowrap">
        <i data-lucide="clock" class="w-3.5 h-3.5 text-sky-400 shrink-0"></i>
        <span>Checked Out {{ $time }}</span>
    </span>
@elseif ($status === 'Available')
    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-400 whitespace-nowrap">
        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 shrink-0"></i>
        <span>Available</span>
    </span>
@else
    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-400 whitespace-nowrap">
        <i data-lucide="wrench" class="w-3.5 h-3.5 shrink-0"></i>
        <span>Maintenance</span>
    </span>
@endif
