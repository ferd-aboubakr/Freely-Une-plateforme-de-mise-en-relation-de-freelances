<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function users(): View
    {
        if (!auth()->user()->hasPermissionTo('manage users')) {
            abort(403);
        }

        $users = User::with('roles')->latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function editUserRole(User $user): View
    {
        if (!auth()->user()->hasPermissionTo('manage users')) {
            abort(403);
        }

        $roles = ['Admin', 'Client', 'Freelance'];
        return view('admin.edit-role', compact('user', 'roles'));
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        if (!auth()->user()->hasPermissionTo('manage users')) {
            abort(403);
        }

        $request->validate([
            'role' => 'required|in:Admin,Client,Freelance',
        ]);

        // Remove all existing roles
        $user->roles()->detach();
        
        // Assign new role
        $user->assignRole($request->role);

        return redirect()->route('admin.users')->with('success', 'User role updated successfully!');
    }
}
