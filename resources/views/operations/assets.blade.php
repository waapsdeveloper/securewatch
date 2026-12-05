@extends('layouts.app')

@section('content')
    <div class="space-y-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Total Armory Assets</div><div class="text-2xl font-display font-semibold text-white tabular-nums mt-1">{{ $inventory['total'] }}</div></div>
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Checked Out to Field</div><div class="text-2xl font-display font-semibold text-sky-400 tabular-nums mt-1">{{ $inventory['checkedOut'] }}</div></div>
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Available in Vault</div><div class="text-2xl font-display font-semibold text-emerald-400 tabular-nums mt-1">{{ $inventory['available'] }}</div></div>
            <div class="bg-[#121A26] border border-[#223044] rounded-lg px-4 py-3"><div class="text-xs text-slate-400">Maintenance Bench</div><div class="text-2xl font-display font-semibold text-amber-400 tabular-nums mt-1">{{ $inventory['maintenance'] }}</div></div>
        </div>
        <div class="flex flex-wrap items-center justify-end gap-2">
            <button type="button" data-static-action class="px-3 py-2 rounded-md text-xs font-medium bg-[#182334] hover:bg-[#223044] border border-[#2A3B54] text-slate-200">Issue Weapon</button>
            <button type="button" data-static-action class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                Register Asset
            </button>
        </div>
        <div class="bg-[#121A26] border border-[#223044] rounded-lg overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                        <th class="py-3 px-4 font-medium">Serial & Model</th>
                        <th class="py-3 px-3 font-medium">Category</th>
                        <th class="py-3 px-3 font-medium">Vault / Bench</th>
                        <th class="py-3 px-3 font-medium">Assigned Officer</th>
                        <th class="py-3 px-3 font-medium">Status</th>
                        <th class="py-3 px-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1C2738] text-xs">
                    @foreach ($weapons as $weapon)
                        <tr data-search="{{ $weapon['serial'] }} {{ $weapon['model'] }} {{ $weapon['assignedGuardName'] }} {{ $weapon['armoryVault'] }} {{ $weapon['category'] }}" class="hover:bg-[#172130]">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <x-weapon-icon :subtype="$weapon['subType']" />
                                    <div>
                                        <div class="font-mono font-semibold text-slate-100 whitespace-nowrap">{{ $weapon['serial'] }} · <span class="font-sans font-medium">{{ $weapon['model'] }}</span></div>
                                        <div class="text-[11px] text-slate-400">{{ $weapon['caliberOrSpec'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-slate-300 whitespace-nowrap">{{ $weapon['category'] }}</td>
                            <td class="py-3 px-3 font-mono text-slate-300 whitespace-nowrap">{{ $weapon['armoryVault'] }}</td>
                            <td class="py-3 px-3 whitespace-nowrap">{{ $weapon['assignedGuardName'] ?: '—' }}</td>
                            <td class="py-3 px-3"><x-asset-status :status="$weapon['status']" :time="$weapon['checkedOutAt']" /></td>
                            <td class="py-3 px-4 text-right">
                                @if ($weapon['status'] === 'Checked Out')
                                    <button type="button" data-static-action class="px-2.5 py-1 rounded bg-[#182334] border border-[#2A3B54] text-slate-200">Check In</button>
                                @elseif ($weapon['status'] === 'Available')
                                    <button type="button" data-static-action class="px-2.5 py-1 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-300">Assign</button>
                                @else
                                    <span class="text-[11px] text-slate-500">In service</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
