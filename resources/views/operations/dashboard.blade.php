@extends('layouts.app')

@section('content')
    @php
        $selected = collect($guards)->firstWhere('id', 'guard-g1') ?? $guards[0];
    @endphp
    <div id="ops-dashboard" class="grid grid-cols-1 xl:grid-cols-12 gap-4">
        <div class="xl:col-span-8">
            <section class="bg-[#121A26] border border-[#223044] rounded-lg flex flex-col overflow-hidden">
                <div class="px-4 py-3 border-b border-[#223044] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <h2 class="text-sm font-display font-semibold text-slate-100 whitespace-nowrap">1. Real-Time Guard Tracking</h2>
                        <span class="hidden sm:inline text-xs text-slate-500">·</span>
                        <span id="map-site-label" class="hidden sm:inline text-xs text-slate-400 truncate">All Active Sectors</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <select id="site-filter" aria-label="Filter map by site" class="appearance-none bg-[#0B111B] border border-[#26354B] hover:border-slate-500 text-xs font-medium text-slate-200 rounded-md pl-3 pr-8 py-1.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                <option value="all">All Active Sites</option>
                                @foreach ($sites as $site)
                                    <option value="{{ $site['id'] }}">{{ $site['name'] }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2"></i>
                        </div>
                        <button type="button" id="toggle-routes" data-on="true" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium border transition-colors whitespace-nowrap shrink-0 bg-blue-500/15 border-blue-500/40 text-blue-300" title="Toggle patrol routes">
                            <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                            <span class="hidden md:inline">Routes</span>
                        </button>
                    </div>
                </div>

                <div class="relative bg-[#0D1520] h-[290px] sm:h-[320px] overflow-hidden select-none">
                    <div class="absolute top-3 right-3 z-10 flex items-center gap-2">
                        <div class="bg-[#0B111B]/90 border border-[#26354B] rounded-md px-2.5 py-1 text-xs text-slate-300 font-mono tabular-nums inline-flex items-center gap-1.5">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span>{{ $ops['shiftLabel'] }}</span>
                        </div>
                        <button type="button" id="reset-map" class="bg-[#0B111B]/90 border border-[#26354B] hover:border-slate-500 rounded-md p-1.5 text-slate-300 hover:text-white transition-colors" title="Reset map view" aria-label="Reset map view">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                    <div class="absolute bottom-3 right-3 z-10 flex flex-col bg-[#0B111B]/90 border border-[#26354B] rounded-md overflow-hidden">
                        <button type="button" id="zoom-in" class="p-2 text-slate-300 hover:text-white hover:bg-[#172130] transition-colors border-b border-[#26354B]" aria-label="Zoom in">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" id="zoom-out" class="p-2 text-slate-300 hover:text-white hover:bg-[#172130] transition-colors" aria-label="Zoom out">
                            <i data-lucide="minus" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                    <svg id="tactical-map" viewBox="0 0 920 450" class="w-full h-full transition-transform duration-200 ease-out" role="img" aria-label="Tactical sector map showing active guard patrol locations" style="transform-origin: center center;">
                        <rect width="920" height="450" fill="#131D2A" />
                        <path d="M 590 250 C 660 220, 770 215, 860 275 L 880 410 L 620 420 C 575 370, 560 300, 590 250 Z" fill="#142925" opacity="0.85" />
                        <path d="M 40 20 L 220 20 L 180 125 L 40 140 Z" fill="#142622" opacity="0.7" />
                        <g fill="#192536" stroke="#223147" stroke-width="1">
                            <rect x="65" y="155" width="90" height="58" rx="4" />
                            <rect x="175" y="135" width="110" height="65" rx="4" />
                            <rect x="305" y="65" width="105" height="60" rx="4" />
                            <rect x="440" y="60" width="130" height="72" rx="4" />
                            <rect x="605" y="55" width="120" height="82" rx="4" />
                            <rect x="750" y="75" width="115" height="78" rx="4" />
                            <rect x="80" y="275" width="105" height="75" rx="4" />
                            <rect x="215" y="268" width="95" height="68" rx="4" />
                            <rect x="340" y="270" width="110" height="70" rx="4" />
                            <rect x="475" y="190" width="92" height="82" rx="4" />
                        </g>
                        <g stroke="#243347" stroke-width="7" stroke-linecap="round" fill="none">
                            <path d="M 20 245 L 460 155 L 895 195" />
                            <path d="M 110 25 L 155 430" />
                            <path d="M 310 20 L 285 430" />
                            <path d="M 475 20 L 430 430" />
                            <path d="M 675 20 L 580 430" />
                            <path d="M 30 365 L 545 320 L 890 360" />
                        </g>
                        <g stroke="#1E2B3D" stroke-width="2.5" fill="none">
                            <path d="M 40 120 L 880 115" />
                            <path d="M 160 220 L 660 240" />
                            <path d="M 225 45 L 225 415" />
                            <path d="M 755 45 L 710 420" />
                        </g>
                        <g fill="#5B708B" font-size="11" font-family="JetBrains Mono, monospace">
                            <text x="80" y="188">ZONE A · ATRIUM</text>
                            <text x="320" y="98">ZONE B · NORTH</text>
                            <text x="488" y="232">ZONE C</text>
                            <text x="225" y="305">ZONE D</text>
                            <text x="640" y="330">PERIMETER PARK</text>
                            <text x="625" y="98">NORTH DOCK</text>
                        </g>
                        <g id="patrol-routes">
                            <path d="M 140 245 L 220 235 L 270 285 L 245 340 L 180 325 L 140 245" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                            <path d="M 255 225 L 330 140 L 420 118 L 495 155 L 435 235 L 365 250" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                            <path d="M 235 345 L 285 385 L 395 360" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                            <path d="M 465 270 L 520 205 L 595 215 L 560 315 L 475 315 Z" fill="none" stroke="#A78BFA" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                            <path d="M 545 368 L 620 355 L 675 265 L 610 215" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                            <path d="M 695 170 L 755 155 L 785 215 L 725 235" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-opacity="0.55" stroke-dasharray="6 4" />
                        </g>
                        @foreach ($guards as $guard)
                            <g class="map-marker cursor-pointer" transform="translate({{ $guard['mapX'] }}, {{ $guard['mapY'] }})" data-selected="{{ $guard['id'] === $selected['id'] ? 'true' : 'false' }}" data-guard-id="{{ $guard['id'] }}" data-site="{{ $guard['siteId'] }}" data-status="{{ $guard['status'] }}" data-callsign="{{ $guard['callsign'] }}" data-name="{{ $guard['name'] }}" data-site-name="{{ $guard['siteName'] }}" data-location="{{ $guard['location'] }}" data-weapon="{{ $guard['weaponLabel'] }}" data-channel="Radio {{ $guard['radioChannel'] }} · Shift {{ $guard['shiftStart'] }}">
                                <circle class="selection-ring {{ $guard['id'] === $selected['id'] ? '' : 'hidden' }}" r="23" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.9" />
                                <circle r="17" fill="{{ $guard['routeHex'] }}" stroke="#0B111B" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#FFFFFF" font-size="11" font-weight="700" font-family="Plus Jakarta Sans, sans-serif">{{ $guard['callsign'] }}</text>
                                <g transform="translate(22, -17)">
                                    <rect width="118" height="34" rx="5" fill="#0B111B" fill-opacity="0.92" stroke="{{ $guard['id'] === $selected['id'] ? $guard['routeHex'] : '#26354B' }}" stroke-width="{{ $guard['id'] === $selected['id'] ? '1.5' : '1' }}" />
                                    <text x="8" y="14" fill="{{ $guard['routeHex'] }}" font-size="10" font-weight="600" font-family="DM Sans, sans-serif">{{ $guard['mapStatus'] }} · {{ $guard['location'] }}</text>
                                    <text x="8" y="27" fill="#E2E8F0" font-size="11" font-weight="500" font-family="DM Sans, sans-serif">{{ $guard['shortName'] }}</text>
                                </g>
                            </g>
                        @endforeach
                    </svg>
                    <div id="map-empty" class="hidden absolute inset-0 flex items-center justify-center bg-[#0D1520]/80">
                        <div class="text-center px-4">
                            <p class="text-sm text-slate-300 font-medium">No guards match the active map filter.</p>
                            <button type="button" id="map-show-all" class="mt-2 px-3 py-1.5 text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white rounded-md">Show All Units</button>
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#223044] grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#223044]">
                    <div class="px-4 py-3 flex flex-col justify-between gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-400">Guard Status</span>
                            <span class="text-xs font-mono tabular-nums text-slate-300">
                                <span class="text-emerald-400 font-semibold">{{ $map['active'] }} Active</span>
                                · <span class="text-rose-400 font-semibold">{{ $map['break'] }} Break</span>
                                @if ($map['alert'] > 0)
                                    · <span class="text-amber-400 font-semibold">{{ $map['alert'] }} Alert</span>
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center gap-1 bg-[#0B111B] p-1 rounded-md border border-[#1E2B3D]">
                            @foreach (['all' => 'All', 'active' => 'Active', 'alert' => 'Alert', 'break' => 'Break'] as $key => $label)
                                <button type="button" data-status-filter="{{ $key }}" class="flex-1 px-2 py-1 text-xs font-medium rounded transition-colors whitespace-nowrap {{ $key === 'all' ? 'bg-[#1D2A3D] text-white' : 'text-slate-400 hover:text-slate-200' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-medium text-slate-400">Selected Unit</div>
                            <div id="selected-empty" class="hidden mt-1 text-xs text-slate-500">Select a unit on map</div>
                            <div id="selected-details" class="mt-1 text-sm font-medium text-slate-100 truncate">
                                <span id="selected-callsign" class="font-mono text-sky-400">{{ $selected['callsign'] }}</span>
                                · <span id="selected-name">{{ $selected['name'] }}</span>
                                <span id="selected-meta" class="text-xs text-slate-400 block truncate">{{ $selected['status'] }} · {{ $selected['siteName'] }} ({{ $selected['location'] }})</span>
                            </div>
                        </div>
                        <a href="{{ route('personnel') }}" class="px-2.5 py-1.5 text-xs font-medium bg-[#182334] hover:bg-[#223044] text-slate-200 border border-[#2A3B54] rounded-md shrink-0 whitespace-nowrap">Inspect</a>
                    </div>
                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs font-medium text-slate-400">Unit Loadout & Channel</div>
                            <div class="mt-1">
                                <div id="selected-weapon" class="text-sm font-medium text-slate-100 font-mono tabular-nums truncate">{{ $selected['weaponLabel'] }}</div>
                                <div id="selected-channel" class="text-xs text-slate-400 truncate">Radio {{ $selected['radioChannel'] }} · Shift {{ $selected['shiftStart'] }}</div>
                            </div>
                        </div>
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-slate-500 shrink-0"></i>
                    </div>
                </div>
            </section>
        </div>

        <div class="xl:col-span-4 flex flex-col">
            <section class="bg-[#121A26] border border-[#223044] rounded-lg flex flex-col overflow-hidden h-full">
                <div class="px-4 py-3 border-b border-[#223044] flex items-center justify-between gap-2">
                    <h2 class="text-sm font-display font-semibold text-slate-100 whitespace-nowrap">2. Site Deployment Status</h2>
                    <a href="{{ route('sites') }}" class="inline-flex items-center gap-1 text-xs font-medium text-sky-400 hover:text-sky-300 whitespace-nowrap shrink-0">
                        <span>All Sites</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="px-4 py-4 border-b border-[#223044]">
                    <div class="text-xs font-medium text-slate-400 mb-3">Current Site Deployment</div>
                    <div class="flex items-center gap-5">
                        <div class="relative w-28 h-28 shrink-0 flex items-center justify-center">
                            <svg viewBox="0 0 110 110" class="w-full h-full -rotate-90" aria-hidden="true">
                                <circle cx="55" cy="55" r="42" fill="none" stroke="#1E2A3B" stroke-width="12" />
                                <circle data-deployment-filter="secure" cx="55" cy="55" r="42" fill="none" stroke="#38BDF8" stroke-width="12" stroke-dasharray="{{ $deployment['secureArc'] }} {{ $deployment['circumference'] }}" class="cursor-pointer" />
                                <circle data-deployment-filter="alert" cx="55" cy="55" r="42" fill="none" stroke="#F59E0B" stroke-width="12" stroke-dasharray="{{ $deployment['alertArc'] }} {{ $deployment['circumference'] }}" stroke-dashoffset="{{ $deployment['alertOffset'] }}" class="cursor-pointer" />
                                <circle data-deployment-filter="critical" cx="55" cy="55" r="42" fill="none" stroke="#EF4444" stroke-width="12" stroke-dasharray="{{ $deployment['criticalArc'] }} {{ $deployment['circumference'] }}" stroke-dashoffset="{{ $deployment['criticalOffset'] }}" class="cursor-pointer" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-xl font-display font-bold text-slate-100 tabular-nums leading-none">{{ $deployment['securePct'] }}%</span>
                                <span class="text-[11px] text-slate-400 mt-1">Secure</span>
                            </div>
                        </div>
                        <div class="flex-1 space-y-2 min-w-0">
                            <button type="button" data-deployment-filter="secure" class="w-full flex items-center justify-between text-xs px-2 py-1 rounded transition-colors hover:bg-[#172130] text-slate-300">
                                <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-sm bg-sky-400 shrink-0"></span><span>Secure</span></span>
                                <span class="font-mono tabular-nums text-slate-200 font-medium">{{ $deployment['secureGuards'] }} Active</span>
                            </button>
                            <button type="button" data-deployment-filter="alert" class="w-full flex items-center justify-between text-xs px-2 py-1 rounded transition-colors hover:bg-[#172130] text-slate-300">
                                <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400 shrink-0"></span><span>Alert</span></span>
                                <span class="font-mono tabular-nums text-slate-200 font-medium">{{ $deployment['alertGuards'] }} Guards</span>
                            </button>
                            <button type="button" data-deployment-filter="critical" class="w-full flex items-center justify-between text-xs px-2 py-1 rounded transition-colors hover:bg-[#172130] text-slate-300">
                                <span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500 shrink-0"></span><span>Critical</span></span>
                                <span class="font-mono tabular-nums text-slate-200 font-medium">{{ $deployment['criticalGuards'] }} Guards</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                                <th class="py-2.5 px-4 font-medium">Sites ({{ $deployment['activeCount'] }}/{{ $deployment['totalCount'] }} Active)</th>
                                <th class="py-2.5 px-2 font-medium">Status</th>
                                <th class="py-2.5 px-4 font-medium text-right">Deployment</th>
                            </tr>
                        </thead>
                        <tbody id="deployment-body" class="divide-y divide-[#1C2738] text-xs">
                            @foreach ($deployment['rows'] as $index => $site)
                                <tr data-deployment-row data-site-id="{{ $site['id'] }}" data-posture="{{ $site['status'] }}" class="transition-colors cursor-pointer hover:bg-[#172130] {{ $index >= 5 ? 'hidden' : '' }}">
                                    <td class="py-2.5 px-4 font-medium text-slate-200 whitespace-nowrap">{{ $site['name'] }}</td>
                                    <td class="py-2.5 px-2"><x-site-status :status="$site['status']" /></td>
                                    <td class="py-2.5 px-4 text-right font-mono tabular-nums text-slate-300 whitespace-nowrap">{{ $site['guardsAssigned'] }} Guards</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="xl:col-span-6">
            <section class="bg-[#121A26] border border-[#223044] rounded-lg flex flex-col overflow-hidden">
                <div class="px-4 py-3 border-b border-[#223044] flex items-center justify-between gap-2">
                    <h2 class="text-sm font-display font-semibold text-slate-100 whitespace-nowrap">3. Weapon Inventory Assignment</h2>
                    <div class="flex items-center gap-3">
                        <button type="button" data-static-action class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white whitespace-nowrap shrink-0">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Issue Weapon</span>
                        </button>
                        <a href="{{ route('assets') }}" class="inline-flex items-center gap-1 text-xs font-medium text-sky-400 hover:text-sky-300 whitespace-nowrap shrink-0">
                            <span>Armory</span>
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-12 divide-y md:divide-y-0 md:divide-x divide-[#223044]">
                    <div class="md:col-span-5 p-4 flex flex-col justify-between gap-4">
                        <div class="text-xs font-medium text-slate-400">Asset & Weapon Inventory</div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-200">Firearms</span>
                                <span class="font-mono tabular-nums text-emerald-400">{{ $inventory['firearmsAssignedPct'] }}% deployed</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div><div class="text-xl font-display font-semibold text-sky-400 tabular-nums leading-tight">{{ $inventory['firearmsTotal'] }}</div><div class="text-[11px] text-slate-400">Tracked</div></div>
                                <div><div class="text-xl font-display font-semibold text-amber-400 tabular-nums leading-tight">{{ $inventory['firearmsAssigned'] }}</div><div class="text-[11px] text-slate-400">Assigned</div></div>
                                <div><div class="text-xl font-display font-semibold text-emerald-400 tabular-nums leading-tight">{{ $inventory['firearmsAvailable'] }}</div><div class="text-[11px] text-slate-400">Available</div></div>
                            </div>
                            <div class="h-1.5 w-full bg-[#1E2A3B] rounded-full overflow-hidden"><div class="h-full bg-sky-400" style="width: {{ $inventory['firearmsAssignedPct'] }}%"></div></div>
                        </div>
                        <div class="border-t border-[#1E2B3D]"></div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-200">Non-Lethal</span>
                                <span class="font-mono tabular-nums text-slate-400">{{ $inventory['nonLethalAssignedPct'] }}% deployed</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div><div class="text-xl font-display font-semibold text-slate-200 tabular-nums leading-tight">{{ $inventory['nonLethalTotal'] }}</div><div class="text-[11px] text-slate-400">Tracked</div></div>
                                <div><div class="text-xl font-display font-semibold text-amber-400 tabular-nums leading-tight">{{ $inventory['nonLethalAssigned'] }}</div><div class="text-[11px] text-slate-400">Assigned</div></div>
                                <div><div class="text-xl font-display font-semibold text-emerald-400 tabular-nums leading-tight">{{ $inventory['nonLethalAvailable'] }}</div><div class="text-[11px] text-slate-400">Available</div></div>
                            </div>
                            <div class="h-1.5 w-full bg-[#1E2A3B] rounded-full overflow-hidden"><div class="h-full bg-amber-400" style="width: {{ $inventory['nonLethalAssignedPct'] }}%"></div></div>
                        </div>
                    </div>
                    <div class="md:col-span-7 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                                    <th class="py-2.5 px-4 font-medium">Weapon / Holder</th>
                                    <th class="py-2.5 px-2 font-medium">Status</th>
                                    <th class="py-2.5 px-4 font-medium text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1C2738] text-xs">
                                @foreach ($weapons as $weapon)
                                    <tr class="hover:bg-[#172130] transition-colors">
                                        <td class="py-2.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <x-weapon-icon :subtype="$weapon['subType']" />
                                                <div class="min-w-0">
                                                    <div class="font-mono font-medium text-slate-100 whitespace-nowrap">
                                                        {{ $weapon['serial'] }}
                                                        @if ($weapon['assignedGuardName'])
                                                            <span class="font-sans text-slate-400 font-normal">({{ $weapon['assignedGuardName'] }})</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-[11px] text-slate-500 truncate">{{ $weapon['model'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2"><x-asset-status :status="$weapon['status']" :time="$weapon['checkedOutAt']" /></td>
                                        <td class="py-2.5 px-4 text-right">
                                            @if ($weapon['status'] === 'Checked Out')
                                                <button type="button" data-static-action class="px-2.5 py-1 rounded text-xs font-medium bg-[#182334] hover:bg-[#223044] text-slate-200 border border-[#2A3B54] whitespace-nowrap">Check In</button>
                                            @elseif ($weapon['status'] === 'Available')
                                                <button type="button" data-static-action class="px-2.5 py-1 rounded text-xs font-medium bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-300 border border-emerald-500/30 whitespace-nowrap">Assign</button>
                                            @else
                                                <span class="text-[11px] text-slate-500 whitespace-nowrap">In Service</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <div class="xl:col-span-6">
            <section class="bg-[#121A26] border border-[#223044] rounded-lg flex flex-col overflow-hidden h-full">
                <div class="px-4 py-3 border-b border-[#223044] flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-display font-semibold text-slate-100 whitespace-nowrap">4. Active Guard Feed</h2>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center gap-1 bg-[#0B111B] p-0.5 rounded-md border border-[#1E2B3D]">
                            @foreach (['all' => 'All', 'patrol' => 'Patrol', 'alert' => 'Alert', 'break' => 'Break'] as $key => $label)
                                <button type="button" data-feed-filter="{{ $key }}" class="px-2 py-1 text-[11px] font-medium rounded transition-colors whitespace-nowrap {{ $key === 'all' ? 'bg-[#1D2A3D] text-white' : 'text-slate-400 hover:text-slate-200' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                        <a href="{{ route('personnel') }}" class="inline-flex items-center gap-1 text-xs font-medium text-sky-400 hover:text-sky-300 whitespace-nowrap shrink-0">
                            <span>Roster</span>
                            <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                                <th class="py-2.5 px-4 font-medium">Officer</th>
                                <th class="py-2.5 px-2 font-medium">Site</th>
                                <th class="py-2.5 px-2 font-medium">Status</th>
                                <th class="py-2.5 px-4 font-medium text-right">Location</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1C2738] text-xs">
                            @foreach ($feed as $index => $guard)
                                <tr data-feed-row data-feed-status="{{ $guard['status'] }}" class="hover:bg-[#172130] transition-colors {{ $index >= 5 ? 'hidden' : '' }}">
                                    <td class="py-2.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 text-xs rounded-md flex items-center justify-center font-display font-semibold text-white shrink-0 border border-white/10" style="background-color: {{ $guard['avatarColor'] }}">{{ $guard['initials'] }}</div>
                                            <div class="min-w-0">
                                                <div class="font-medium text-slate-100 whitespace-nowrap">{{ $guard['shortName'] }}</div>
                                                <div class="text-[11px] font-mono text-slate-500">{{ $guard['callsign'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-2 text-slate-300 whitespace-nowrap">{{ $guard['siteName'] }}</td>
                                    <td class="py-2.5 px-2"><x-guard-status :status="$guard['status']" /></td>
                                    <td class="py-2.5 px-4 text-right font-mono text-slate-300 whitespace-nowrap">{{ $guard['location'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
