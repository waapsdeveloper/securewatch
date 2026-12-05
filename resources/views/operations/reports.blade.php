@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Active Guards Logged</div><div class="text-2xl font-display font-semibold text-white tabular-nums mt-1">{{ $ops['activePersonnel'] }}</div></div>
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Weapons in Field Custody</div><div class="text-2xl font-display font-semibold text-sky-400 tabular-nums mt-1">{{ $inventory['checkedOut'] }}</div></div>
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Unresolved Incidents</div><div class="text-2xl font-display font-semibold text-amber-400 tabular-nums mt-1">{{ $ops['activeIncidentCount'] }}</div></div>
        </div>
        <div class="bg-[#121A26] border border-[#223044] rounded-lg overflow-hidden">
            <div class="px-4 py-3 border-b border-[#223044] flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-display font-semibold text-slate-100">Shift Chain-of-Custody & Operations Log</h3>
                    <p class="text-xs text-slate-400">Audit trail of armory checkouts, unit dispatches, and site alerts</p>
                </div>
                <button type="button" id="export-audit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-medium bg-[#182334] hover:bg-[#223044] border border-[#2A3B54] text-slate-200 whitespace-nowrap">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    Export CSV
                </button>
            </div>
            <div class="overflow-x-auto">
                <table id="audit-table" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                            <th class="py-2.5 px-4 font-medium">Time</th>
                            <th class="py-2.5 px-3 font-medium">Category</th>
                            <th class="py-2.5 px-3 font-medium">Actor</th>
                            <th class="py-2.5 px-3 font-medium">Action</th>
                            <th class="py-2.5 px-4 font-medium">Target</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1C2738] text-xs">
                        @foreach ($audit as $entry)
                            <tr data-search="{{ $entry['actor'] }} {{ $entry['action'] }} {{ $entry['target'] }} {{ $entry['category'] }}" class="hover:bg-[#172130]">
                                <td class="py-2.5 px-4 font-mono tabular-nums text-slate-400 whitespace-nowrap">{{ $entry['timestamp'] }}</td>
                                <td class="py-2.5 px-3 text-sky-400 font-medium whitespace-nowrap">{{ $entry['category'] }}</td>
                                <td class="py-2.5 px-3 text-slate-200 whitespace-nowrap">{{ $entry['actor'] }}</td>
                                <td class="py-2.5 px-3 text-slate-100">{{ $entry['action'] }}</td>
                                <td class="py-2.5 px-4 text-slate-300">{{ $entry['target'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
