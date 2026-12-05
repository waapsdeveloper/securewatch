@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($sites as $site)
            @php $fill = (int) min(100, round(($site['guardsAssigned'] / max(1, $site['targetGuards'])) * 100)); @endphp
            <article data-search="{{ $site['name'] }} {{ $site['code'] }} {{ $site['address'] }} {{ $site['supervisor'] }}" class="bg-[#121A26] border border-[#223044] rounded-lg p-4 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-[11px] font-mono text-slate-400">{{ $site['code'] }} · Lead {{ $site['supervisor'] }}</div>
                            <h3 class="text-base font-display font-semibold text-slate-100 mt-0.5 truncate">{{ $site['name'] }}</h3>
                            <p class="text-xs text-slate-400 truncate mt-0.5">{{ $site['address'] }}</p>
                        </div>
                        <x-site-status :status="$site['status']" />
                    </div>
                    <div class="mt-4 space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-400">Guard Staffing</span>
                            <span class="font-mono tabular-nums text-slate-200">{{ $site['guardsAssigned'] }} / {{ $site['targetGuards'] }} assigned</span>
                        </div>
                        <div class="h-1.5 w-full bg-[#1E2A3B] rounded-full overflow-hidden">
                            <div class="h-full bg-sky-400" style="width: {{ $fill }}%"></div>
                        </div>
                    </div>
                    <div class="mt-3 text-xs text-slate-400">
                        <span class="text-slate-500">Active Zones: </span>
                        <span class="text-slate-300">{{ implode(' · ', $site['activeZones']) }}</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#223044] flex items-center justify-between gap-2">
                    <span class="text-xs text-slate-400">Last sweep {{ $site['lastSweep'] }}</span>
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded text-xs font-medium bg-[#182334] hover:bg-[#223044] border border-[#2A3B54] text-sky-300 whitespace-nowrap">Track on Map</a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
