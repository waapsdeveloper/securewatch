@php
    $page = $page ?? 'dashboard';
    $titles = [
        'dashboard' => 'Operations Dashboard',
        'personnel' => 'Security Personnel',
        'sites' => 'Site Deployments',
        'assets' => 'Weapon & Asset Armory',
        'incidents' => 'Incidents & Active Alerts',
        'reports' => 'Shift Reports & Custody Log',
        'settings' => 'Operations Settings',
        'users' => 'User Management',
    ];
    $title = $titles[$page] ?? 'Operations';
    $user = auth()->user();
    $nav = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard'],
        ['id' => 'personnel', 'label' => 'Personnel', 'icon' => 'users', 'route' => 'personnel'],
        ['id' => 'sites', 'label' => 'Sites', 'icon' => 'building-2', 'route' => 'sites'],
        ['id' => 'assets', 'label' => 'Assets', 'icon' => 'package-check', 'route' => 'assets'],
        ['id' => 'incidents', 'label' => 'Incidents', 'icon' => 'alert-triangle', 'route' => 'incidents', 'badge' => $ops['activeIncidentCount'] ?? 0],
        ['id' => 'reports', 'label' => 'Reports', 'icon' => 'file-text', 'route' => 'reports'],
        ['id' => 'settings', 'label' => 'Settings', 'icon' => 'settings', 'route' => 'settings'],
    ];
    if ($user?->isSuperAdmin()) {
        $nav[] = ['id' => 'users', 'label' => 'Users', 'icon' => 'user-cog', 'route' => 'users.index'];
    }
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — SecureWatch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B111B] text-slate-100 antialiased selection:bg-blue-500/30 selection:text-blue-100">
    <div class="min-h-screen bg-[#0B111B] text-slate-100 flex">
        <aside class="hidden lg:flex lg:w-60 lg:flex-col lg:fixed lg:inset-y-0 bg-[#0E1522] border-r border-[#1E2B3D] z-30">
            <a href="{{ route('dashboard') }}" class="h-14 px-5 border-b border-[#1E2B3D] flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-md bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-sky-400 shrink-0">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <span class="font-display font-bold text-sm tracking-tight text-white whitespace-nowrap">SecureWatch</span>
            </a>
            <div id="ops-clock" class="px-5 py-3 border-b border-[#1E2B3D] text-xs font-mono text-slate-400 tabular-nums">
                {{ now()->utc()->format('M d, Y · H:i') }} GMT
            </div>
            <nav class="flex-1 p-3 space-y-1 overflow-y-auto" aria-label="Main navigation">
                @foreach ($nav as $item)
                    @php $active = $page === $item['id']; @endphp
                    <a href="{{ route($item['route']) }}" class="w-full flex items-center justify-between px-3 py-2.5 rounded-md text-xs font-medium transition-colors {{ $active ? 'bg-[#182436] text-white border border-[#283B57]' : 'text-slate-400 hover:text-slate-100 hover:bg-[#141D2C] border border-transparent' }}">
                        <span class="flex items-center gap-2.5 whitespace-nowrap">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 {{ $active ? 'text-sky-400' : 'text-slate-400' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if (($item['badge'] ?? 0) > 0)
                            <span class="font-mono tabular-nums text-[11px] font-semibold px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-300 border border-rose-500/30">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
            <div class="p-4 border-t border-[#1E2B3D] space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-400">
                    <span>Active Rotation</span>
                    <span class="font-mono tabular-nums text-slate-200">8h Shift</span>
                </div>
                <div class="text-[11px] text-slate-500">{{ $user->name }} · {{ $user->role?->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[11px] text-slate-400 hover:text-white">Sign out</button>
                </form>
            </div>
        </aside>

        <div id="mobile-menu" class="fixed inset-0 z-50 hidden lg:hidden flex bg-black/65">
            <aside class="w-64 bg-[#0E1522] border-r border-[#1E2B3D] h-full flex flex-col" onclick="event.stopPropagation()">
                <div class="h-14 px-4 border-b border-[#1E2B3D] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield" class="w-4 h-4 text-sky-400"></i>
                        <span class="font-display font-bold text-sm text-white">SecureWatch</span>
                    </div>
                    <button type="button" id="close-menu" class="p-1.5 text-slate-400 hover:text-white" aria-label="Close navigation">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
                <nav class="p-3 space-y-1 flex-1 overflow-y-auto">
                    @foreach ($nav as $item)
                        @php $active = $page === $item['id']; @endphp
                        <a href="{{ route($item['route']) }}" class="w-full flex items-center justify-between px-3 py-2.5 rounded-md text-xs font-medium {{ $active ? 'bg-[#182436] text-white' : 'text-slate-400 hover:text-white hover:bg-[#141D2C]' }}">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                                <span>{{ $item['label'] }}</span>
                            </span>
                            @if (($item['badge'] ?? 0) > 0)
                                <span class="font-mono text-[11px] px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-300">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </aside>
        </div>

        <div class="flex-1 lg:pl-60 flex flex-col min-w-0">
            <header class="h-14 sticky top-0 z-20 bg-[#0E1522]/95 backdrop-blur-sm border-b border-[#1E2B3D] px-4 lg:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="open-menu" class="lg:hidden p-2 -ml-2 text-slate-300 hover:text-white rounded-md hover:bg-[#172130]" aria-label="Open navigation menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="hidden sm:inline text-xs text-slate-500 whitespace-nowrap">Operations</span>
                        <span class="hidden sm:inline text-xs text-slate-600">/</span>
                        <h1 class="text-sm font-display font-semibold text-white truncate">{{ $title }}</h1>
                    </div>
                </div>

                @if (($ops['activeIncidentCount'] ?? 0) > 0)
                    <div id="alert-banner" class="hidden xl:flex items-center bg-rose-950/50 border border-rose-500/40 rounded-md overflow-hidden">
                        <a href="{{ route('incidents') }}" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-rose-200 hover:bg-rose-900/40 transition-colors whitespace-nowrap">
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5 text-rose-400 shrink-0"></i>
                            <span class="tabular-nums">{{ $ops['activeIncidentCount'] }} active {{ $ops['activeIncidentCount'] === 1 ? 'Alert' : 'Alerts' }}</span>
                        </a>
                        <button type="button" id="dismiss-alerts" class="px-2 py-1.5 text-rose-300 hover:text-white hover:bg-rose-900/40 border-l border-rose-500/30" aria-label="Dismiss alert banner">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                @endif

                <div class="flex items-center gap-3 shrink-0">
                    <div class="relative hidden sm:block">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="search" data-ops-search placeholder="Search guards, serials, sites..." aria-label="Search guards, weapon serials, or sites" class="w-48 md:w-64 bg-[#0B111B] border border-[#223044] focus:border-blue-500 rounded-md pl-8 pr-3 py-1.5 text-xs text-slate-100 placeholder:text-slate-500 focus:outline-none">
                    </div>
                    <div id="alerts-wrap" class="relative">
                        <button type="button" id="alerts-bell" class="relative p-2 rounded-md text-slate-300 hover:text-white hover:bg-[#172130] transition-colors" aria-label="View active alerts">
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            @if (($ops['activeIncidentCount'] ?? 0) > 0)
                                <span class="absolute top-1 right-1 min-w-[14px] h-[14px] px-1 rounded-full bg-rose-600 text-[10px] font-mono font-bold text-white flex items-center justify-center leading-none">{{ $ops['activeIncidentCount'] }}</span>
                            @endif
                        </button>
                        <div id="alerts-menu" class="hidden absolute right-0 mt-2 w-80 bg-[#121A26] border border-[#26354B] rounded-lg shadow-xl z-40 overflow-hidden">
                            <div class="px-3.5 py-2.5 border-b border-[#223044] flex items-center justify-between">
                                <span class="text-xs font-display font-semibold text-white">Active Security Alerts ({{ $ops['activeIncidentCount'] ?? 0 }})</span>
                                <a href="{{ route('incidents') }}" class="text-[11px] font-medium text-sky-400 hover:text-sky-300">Open Queue</a>
                            </div>
                            <div class="divide-y divide-[#1C2738] max-h-64 overflow-y-auto">
                                @forelse ($ops['activeIncidents'] ?? [] as $incident)
                                    <a href="{{ route('incidents') }}" class="block px-3.5 py-2.5 hover:bg-[#172130] transition-colors">
                                        <div class="text-xs font-medium text-slate-100 truncate">{{ $incident['title'] }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $incident['siteName'] }} · {{ $incident['zone'] }} · {{ $incident['reportedAt'] }}</div>
                                    </a>
                                @empty
                                    <div class="p-4 text-xs text-slate-400 text-center">No open alerts. All sites nominal.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('settings') }}" class="hidden md:inline-flex items-center gap-2 pl-2 pr-2.5 py-1 rounded-md hover:bg-[#172130] text-xs text-slate-200 transition-colors whitespace-nowrap">
                        <span class="w-6 h-6 rounded bg-[#1E2B3D] border border-[#2D405B] flex items-center justify-center font-display font-semibold text-[11px] text-sky-300">{{ $user->initials() }}</span>
                        <span>{{ $user->name }}</span>
                    </a>
                </div>
            </header>

            <div class="px-4 lg:px-6 pt-4 pb-2 flex flex-wrap items-center justify-between gap-3">
                <div class="sm:hidden w-full">
                    <div class="relative">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="search" data-ops-search placeholder="Search guards, serials, sites..." class="w-full bg-[#121A26] border border-[#223044] rounded-md pl-8 pr-3 py-2 text-xs text-slate-100 placeholder:text-slate-500">
                    </div>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <span>Active Personnel: <strong class="text-slate-200 font-mono tabular-nums">{{ $ops['activePersonnel'] ?? 0 }}</strong></span>
                    <span aria-hidden="true">·</span>
                    <span>Firearms Deployed: <strong class="text-slate-200 font-mono tabular-nums">{{ $ops['checkedOut'] ?? 0 }}/{{ $ops['weaponTotal'] ?? 0 }}</strong></span>
                    <span aria-hidden="true" class="hidden sm:inline">·</span>
                    <span class="hidden sm:inline-flex items-center gap-1 font-mono tabular-nums">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-500"></i>
                        <span>{{ $ops['shiftLabel'] ?? '8h shift' }}</span>
                    </span>
                </div>
                <button type="button" id="clear-search" class="hidden px-2.5 py-1 rounded text-xs bg-[#182334] text-slate-300 hover:text-white">
                    Clear search: “<span id="clear-search-label"></span>”
                </button>
            </div>

            <main class="flex-1 px-4 lg:px-6 pb-8 pt-2">
                @if (session('status'))
                    <div class="mb-4 rounded-md border border-emerald-500/30 bg-emerald-500/10 px-4 py-2.5 text-xs text-emerald-300">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-md border border-rose-500/30 bg-rose-500/10 px-4 py-2.5 text-xs text-rose-200">
                        {{ $errors->first() }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <div id="ops-toast" class="hidden fixed bottom-4 right-4 z-50 max-w-xs rounded-md border border-[#26354B] bg-[#121A26] px-4 py-3 text-xs text-slate-200 shadow-xl"></div>
    <script src="{{ asset('vendor/lucide.min.js') }}"></script>
</body>
</html>
