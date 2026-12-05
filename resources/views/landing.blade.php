@extends('layouts.guest')

@section('title', 'SecureWatch — Security Operations')

@section('content')
    <div class="min-h-screen flex flex-col">
        <header class="h-16 border-b border-[#1E2B3D] px-6 lg:px-10 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-md bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-sky-400">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <span class="font-display font-bold text-sm tracking-tight text-white">SecureWatch</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white">Open console</a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white">Sign in</a>
                @endauth
            </div>
        </header>

        <main class="flex-1 px-6 lg:px-10 py-16 max-w-6xl mx-auto w-full">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                <div class="md:col-span-7">
                    <p class="text-xs font-mono uppercase tracking-[0.18em] text-sky-400">Security company operations</p>
                    <h1 class="mt-4 text-4xl sm:text-5xl font-display font-bold text-white leading-tight">
                        Guards hired by the company. Posted to the client’s site.
                    </h1>
                    <p class="mt-5 text-base text-slate-400 leading-relaxed">
                        SecureWatch is the company desk. It shows which guard is deployed, whether they have clocked in, and which weapon is in their hands. The client owns the site. The company owns the roster and the armoury.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md text-sm font-medium bg-blue-600 hover:bg-blue-500 text-white">
                            <i data-lucide="shield" class="w-4 h-4"></i>
                            Sign in to the console
                        </a>
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-md text-sm font-medium border border-[#26354B] text-slate-200 hover:bg-[#141D2C]">View the operations dashboard</a>
                    </div>
                </div>

                <aside class="md:col-span-5 bg-[#121A26] border border-[#223044] rounded-lg p-5">
                    <p class="text-[11px] font-mono uppercase tracking-wider text-sky-400">Company admin sign-in</p>
                    <h2 class="mt-2 text-lg font-display font-semibold text-white">Open the operations console</h2>
                    <p class="mt-2 text-sm text-slate-400">Use this account to walk the dashboard, roster, sites, and armoury.</p>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div>
                            <dt class="text-[11px] uppercase tracking-wider text-slate-500">Email</dt>
                            <dd class="mt-1 font-mono text-slate-100">companyadmin@email.com</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] uppercase tracking-wider text-slate-500">Password</dt>
                            <dd class="mt-1 font-mono text-slate-100">admin123$</dd>
                        </div>
                    </dl>
                    <a href="{{ route('login') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 rounded-md text-sm font-medium bg-blue-600 hover:bg-blue-500 text-white">
                        Sign in as company admin
                    </a>
                </aside>
            </div>

            <section class="mt-16">
                <h2 class="text-xl font-display font-semibold text-white">What the desk covers</h2>
                <p class="mt-2 max-w-3xl text-sm text-slate-400">A deployment is the only link between a company guard and a client site. Attendance is clocked at that post. A weapon stays with the guard until it is handed back to the armoury.</p>
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-sky-400">
                            <i data-lucide="map" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Live deployment map</h3>
                        <p class="mt-2 text-sm text-slate-400">See every active post, the guard on it, and whether the site is secure, on alert, or critical.</p>
                    </article>
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400">
                            <i data-lucide="users" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Company roster</h3>
                        <p class="mt-2 text-sm text-slate-400">Guards are hired by the security company. Move them between client sites without changing who they work for.</p>
                    </article>
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-blue-600/15 border border-blue-500/30 flex items-center justify-center text-sky-400">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Client sites</h3>
                        <p class="mt-2 text-sm text-slate-400">Each client keeps their own locations. A posting covers a shift or a date range, then the guard can be moved.</p>
                    </article>
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-violet-500/15 border border-violet-500/30 flex items-center justify-center text-violet-300">
                            <i data-lucide="clock-3" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Attendance at the post</h3>
                        <p class="mt-2 text-sm text-slate-400">Clock-in and clock-out happen at the site the guard is deployed to, so the shift matches the posting.</p>
                    </article>
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400">
                            <i data-lucide="package-check" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Weapon custody</h3>
                        <p class="mt-2 text-sm text-slate-400">A firearm is issued to the guard. Moving them does not change who holds it. Returning it is a separate handover to the company armoury.</p>
                    </article>
                    <article class="bg-[#121A26] border border-[#223044] rounded-lg p-5">
                        <div class="w-9 h-9 rounded-md bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-300">
                            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        </div>
                        <h3 class="mt-4 text-base font-display font-semibold text-white">Incidents and shift reports</h3>
                        <p class="mt-2 text-sm text-slate-400">Open alerts stay on the site they happened at. End-of-shift reports cover who was posted, who was on duty, and which weapons were out.</p>
                    </article>
                </div>
            </section>
        </main>
    </div>
@endsection
