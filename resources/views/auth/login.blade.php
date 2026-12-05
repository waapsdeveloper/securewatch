@extends('layouts.guest')

@section('title', 'Sign in — SecureWatch')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <a href="{{ route('landing') }}" class="flex items-center justify-center gap-2.5 mb-8">
                <div class="w-9 h-9 rounded-md bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-sky-400">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <span class="font-display font-bold text-base text-white">SecureWatch</span>
            </a>

            <div class="bg-[#121A26] border border-[#223044] rounded-lg p-6">
                <h1 class="text-lg font-display font-semibold text-white">Sign in</h1>
                <p class="mt-1 text-xs text-slate-400">Operations console for company guards, client sites, and armory custody.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full bg-[#0B111B] border border-[#26354B] focus:border-blue-500 rounded-md px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full bg-[#0B111B] border border-[#26354B] focus:border-blue-500 rounded-md px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:outline-none">
                    </div>
                    @error('email')
                        <p class="text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                    <label class="flex items-center gap-2 text-xs text-slate-400">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[#26354B] bg-[#0B111B] text-blue-600">
                        Keep me signed in
                    </label>
                    <button type="submit" class="w-full px-4 py-2.5 rounded-md text-sm font-medium bg-blue-600 hover:bg-blue-500 text-white">Enter console</button>
                </form>
            </div>

            <div class="mt-4 rounded-lg border border-[#223044] bg-[#0E1522] px-4 py-3 text-xs text-slate-400">
                <div class="font-medium text-slate-300">Company admin</div>
                <div class="mt-1 font-mono text-slate-200">companyadmin@email.com</div>
                <div class="font-mono text-slate-200">admin123$</div>
            </div>
        </div>
    </div>
@endsection
