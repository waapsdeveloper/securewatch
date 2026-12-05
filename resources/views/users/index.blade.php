@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-4">
        <section class="xl:col-span-4 bg-[#121A26] border border-[#223044] rounded-lg p-4">
            <h2 class="text-sm font-display font-semibold text-white">Add user</h2>
            <p class="mt-1 text-xs text-slate-400">Create an account and assign one of the six roles.</p>
            <form method="POST" action="{{ route('users.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label for="name" class="block text-xs text-slate-400 mb-1">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required class="w-full bg-[#0B111B] border border-[#26354B] rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="email" class="block text-xs text-slate-400 mb-1">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full bg-[#0B111B] border border-[#26354B] rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="password" class="block text-xs text-slate-400 mb-1">Password</label>
                    <input id="password" name="password" type="password" required class="w-full bg-[#0B111B] border border-[#26354B] rounded-md px-3 py-2 text-xs text-slate-100 focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="role_id" class="block text-xs text-slate-400 mb-1">Role</label>
                    <select id="role_id" name="role_id" required class="w-full bg-[#0B111B] border border-[#26354B] rounded-md px-3 py-2 text-xs text-slate-200">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    Create user
                </button>
            </form>
        </section>

        <section class="xl:col-span-8 bg-[#121A26] border border-[#223044] rounded-lg overflow-x-auto">
            <div class="px-4 py-3 border-b border-[#223044]">
                <h2 class="text-sm font-display font-semibold text-white">Directory</h2>
                <p class="text-xs text-slate-400">{{ $users->count() }} {{ $users->count() === 1 ? 'account' : 'accounts' }}</p>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#223044] text-xs font-medium text-slate-400">
                        <th class="py-3 px-4 font-medium">User</th>
                        <th class="py-3 px-3 font-medium">Role</th>
                        <th class="py-3 px-4 font-medium text-right">Access</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1C2738] text-xs">
                    @foreach ($users as $account)
                        <tr data-search="{{ $account->name }} {{ $account->email }} {{ $account->role?->name }}" class="hover:bg-[#172130]">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-md bg-[#1E2B3D] border border-[#2D405B] flex items-center justify-center font-display font-semibold text-[11px] text-sky-300">{{ $account->initials() }}</div>
                                    <div>
                                        <div class="font-medium text-slate-100 whitespace-nowrap">{{ $account->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $account->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('users.update', $account) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role_id" class="bg-[#0B111B] border border-[#26354B] rounded px-2 py-1 text-xs text-slate-200">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}" @selected($account->role_id === $role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded bg-[#182334] hover:bg-[#223044] border border-[#2A3B54] text-slate-200">Save</button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if ($account->is(auth()->user()))
                                    <span class="text-[11px] text-slate-500">Signed in</span>
                                @else
                                    <form method="POST" action="{{ route('users.destroy', $account) }}" onsubmit="return confirm('Remove {{ $account->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded text-rose-300 border border-rose-500/30 bg-rose-500/10 hover:bg-rose-500/20">Remove</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection
