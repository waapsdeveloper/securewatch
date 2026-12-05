<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'page' => 'users',
            'users' => User::query()->with('role')->orderBy('name')->get(),
            'roles' => Role::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
        ]);

        User::query()->create($data);

        return redirect()
            ->route('users.index')
            ->with('status', $data['name'].' was added.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')],
        ]);

        $role = Role::query()->findOrFail($data['role_id']);

        if ($user->is($request->user()) && $role->slug !== 'superadmin') {
            return back()->withErrors([
                'role_id' => 'You cannot remove your own superadmin access.',
            ]);
        }

        $user->update(['role_id' => $role->id]);

        return redirect()
            ->route('users.index')
            ->with('status', $user->name.' is now '.$role->name.'.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors([
                'user' => 'You cannot remove the account you are signed in with.',
            ]);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('status', $name.' was removed.');
    }
}
