@extends('layouts.app')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div class="bg-[#121A26] border border-[#223044] rounded-lg divide-y divide-[#223044]">
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-medium text-slate-100">Compact Table Density</div>
                    <div class="text-xs text-slate-400">Reduce vertical padding in Personnel and Armory ledgers</div>
                </div>
                <button type="button" data-switch data-on="false" role="switch" aria-checked="false" class="w-11 h-6 rounded-full p-0.5 shrink-0 bg-[#26354B]">
                    <span data-knob class="block w-5 h-5 rounded-full bg-white translate-x-0"></span>
                </button>
            </div>
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-medium text-slate-100">Two-Person Armory Verification</div>
                    <div class="text-xs text-slate-400">Flag firearm checkouts in the custody log for supervisor counter-sign</div>
                </div>
                <button type="button" data-switch data-on="true" role="switch" aria-checked="true" class="w-11 h-6 rounded-full p-0.5 shrink-0 bg-blue-600">
                    <span data-knob class="block w-5 h-5 rounded-full bg-white translate-x-5"></span>
                </button>
            </div>
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-medium text-slate-100">Standard Shift Length</div>
                    <div class="text-xs text-slate-400">Default patrol rotation duration for shift handover clocks</div>
                </div>
                <select class="bg-[#0B111B] border border-[#26354B] rounded-md px-3 py-1.5 text-xs text-slate-200">
                    <option value="8" selected>8 Hours</option>
                    <option value="10">10 Hours</option>
                    <option value="12">12 Hours</option>
                </select>
            </div>
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-medium text-slate-100">Signed-in operator</div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->name }} · {{ auth()->user()->role?->name }} · {{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-md text-xs font-medium bg-[#182334] border border-[#2A3B54] text-slate-200">Sign out</button>
                </form>
            </div>
        </div>
    </div>
@endsection
