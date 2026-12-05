@props(['subtype' => 'pistol'])

@if ($subtype === 'carbine')
    <svg viewBox="0 0 36 16" fill="none" {{ $attributes->merge(['class' => 'w-6 h-4 text-slate-400 shrink-0']) }} aria-hidden="true">
        <path d="M2 7h10l2-2h9l2 2h7v2h-7l-1 1h-3l1 4h-3l-1-4h-4l-1 3h-2l1-3H7l-3 3H2V7Z" fill="currentColor" />
        <rect x="14" y="3" width="5" height="1.5" rx="0.5" fill="currentColor" />
    </svg>
@elseif ($subtype === 'taser')
    <svg viewBox="0 0 28 18" fill="none" {{ $attributes->merge(['class' => 'w-6 h-4 text-slate-400 shrink-0']) }} aria-hidden="true">
        <path d="M4 4h16l3 2v3l-3 1H12l-2 6H6l1.5-6H4V4Z" fill="currentColor" />
        <rect x="18" y="5" width="4" height="2" fill="#F59E0B" />
    </svg>
@elseif ($subtype === 'spray')
    <svg viewBox="0 0 20 20" fill="none" {{ $attributes->merge(['class' => 'w-6 h-4 text-slate-400 shrink-0']) }} aria-hidden="true">
        <rect x="7" y="6" width="6" height="11" rx="1.5" fill="currentColor" />
        <path d="M8 6V3.5h4V6" stroke="currentColor" stroke-width="1.5" />
        <rect x="12" y="3.5" width="2.5" height="1.5" fill="#F59E0B" />
    </svg>
@elseif ($subtype === 'radio')
    <i data-lucide="radio" {{ $attributes->merge(['class' => 'w-6 h-4 text-slate-400 shrink-0']) }}></i>
@else
    <svg viewBox="0 0 28 18" fill="none" {{ $attributes->merge(['class' => 'w-6 h-4 text-slate-400 shrink-0']) }} aria-hidden="true">
        <path d="M4 4h18v3.5l-2 1h-6.5l-2 6.5H7l1.8-6.5H4V4Z" fill="currentColor" />
        <path d="M12 8.5h2.5v2.2c0 .6-.5 1-1.1 1H12v-3.2Z" stroke="currentColor" stroke-width="1.2" />
    </svg>
@endif
