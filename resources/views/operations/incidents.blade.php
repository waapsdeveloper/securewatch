@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1 bg-[#121A26] p-1 rounded-md border border-[#223044]">
                <span class="px-3 py-1.5 text-xs font-medium rounded bg-[#1D2A3D] text-white">Active Alerts</span>
                <span class="px-3 py-1.5 text-xs font-medium rounded text-slate-400">All Incidents</span>
                <span class="px-3 py-1.5 text-xs font-medium rounded text-slate-400">Resolved</span>
            </div>
            <button type="button" data-static-action class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md text-xs font-medium bg-rose-600 hover:bg-rose-500 text-white">
                <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                Log Incident
            </button>
        </div>
        <div class="space-y-3">
            @foreach ($incidents as $incident)
                <article data-search="{{ $incident['title'] }} {{ $incident['siteName'] }} {{ $incident['zone'] }} {{ $incident['status'] }}" class="bg-[#121A26] border border-[#223044] rounded-lg p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-severity :severity="$incident['severity']" />
                            <span class="text-xs font-mono text-slate-400">{{ $incident['reportedAt'] }} · {{ $incident['siteName'] }} ({{ $incident['zone'] }})</span>
                            <span class="text-xs text-slate-400">· Status: <strong class="{{ $incident['status'] === 'Resolved' ? 'text-emerald-400' : 'text-amber-300' }} font-medium">{{ $incident['status'] }}</strong></span>
                        </div>
                        <h3 class="text-sm font-display font-semibold text-slate-100">{{ $incident['title'] }}</h3>
                        <p class="text-xs text-slate-400 max-w-3xl">{{ $incident['description'] }}</p>
                    </div>
                    <div class="shrink-0">
                        @if ($incident['status'] === 'Resolved')
                            <span class="text-xs text-emerald-400 font-medium">Cleared ({{ $incident['assignedGuardName'] }})</span>
                        @else
                            <button type="button" data-static-action class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium bg-emerald-600 hover:bg-emerald-500 text-white">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                Mark Resolved
                            </button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
