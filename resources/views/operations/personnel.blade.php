@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1 bg-[#121A26] p-1 rounded-md border border-[#223044]">
                <span class="px-3 py-1.5 text-xs font-medium rounded bg-[#1D2A3D] text-white">All ({{ count($guards) }})</span>
                @foreach (['Patrolling', 'Stationary', 'Responding to Alert', 'On Break', 'Off Duty'] as $status)
                    <span class="px-3 py-1.5 text-xs font-medium rounded text-slate-400">{{ $status }}</span>
                @endforeach
            </div>
            <button type="button" data-static-action class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                Deploy Guard
            </button>
        </div>
        <div class="bg-[#121A26] border border-[#223044] rounded-lg overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                        <th class="py-3 px-4 font-medium">Unit / Officer</th>
                        <th class="py-3 px-3 font-medium">Certification</th>
                        <th class="py-3 px-3 font-medium">Site & Zone</th>
                        <th class="py-3 px-3 font-medium">Assigned Asset</th>
                        <th class="py-3 px-3 font-medium">Status</th>
                        <th class="py-3 px-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1C2738] text-xs">
                    @foreach ($guards as $guard)
                        <tr data-search="{{ $guard['name'] }} {{ $guard['callsign'] }} {{ $guard['siteName'] }} {{ $guard['location'] }} {{ $guard['weaponLabel'] }}" class="hover:bg-[#172130]">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 text-xs rounded-md flex items-center justify-center font-display font-semibold text-white shrink-0 border border-white/10" style="background-color: {{ $guard['avatarColor'] }}">{{ $guard['initials'] }}</div>
                                    <div>
                                        <div class="font-medium text-slate-100 whitespace-nowrap"><span class="font-mono text-sky-400 mr-1.5">{{ $guard['callsign'] }}</span>{{ $guard['name'] }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $guard['role'] }} · Radio {{ $guard['radioChannel'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-slate-300 whitespace-nowrap">{{ $guard['certificationLevel'] }}</td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                <div class="text-slate-200">{{ $guard['siteName'] }}</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $guard['location'] }}</div>
                            </td>
                            <td class="py-3 px-3 font-mono whitespace-nowrap text-slate-200">{{ $guard['weaponLabel'] }}</td>
                            <td class="py-3 px-3"><x-guard-status :status="$guard['status']" /></td>
                            <td class="py-3 px-4 text-right">
                                <button type="button" data-static-action class="px-2.5 py-1 rounded bg-[#182334] hover:bg-[#223044] border border-[#2A3B54] text-slate-200">Manage</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
