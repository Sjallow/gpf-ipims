<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        abort_unless(auth()->user()?->hasRole('superadmin'), 403);
    }

    public function index(): View
    {
        $this->ensureSuperAdmin();

        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->roles()->syncWithPivotValues(
            $validated['roles'],
            ['assigned_by' => auth()->id(), 'assigned_at' => now()],
        );

        return redirect()->route('admin.users.index')->with('success', 'User created and roles assigned.');
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['integer', Rule::exists('roles', 'id')],
        ]);

        $user->roles()->syncWithPivotValues(
            $validated['roles'],
            ['assigned_by' => auth()->id(), 'assigned_at' => now()],
        );

        return redirect()->route('admin.users.index')->with('success', 'User roles updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureSuperAdmin();

        abort_if($user->id === auth()->id(), 403, 'The Super Administrator cannot delete their own account.');

        $user->roles()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
