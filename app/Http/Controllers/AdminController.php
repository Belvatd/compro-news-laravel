<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): View
    {
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalEditors = User::where('role', 'editor')->count();
        $totalRegularUsers = User::where('role', 'user')->orWhereNull('role')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalEditors',
            'totalRegularUsers'
        ));
    }

    /**
     * Display list of all users.
     */
    public function users(): View
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users', compact('users'));
    }

    /**
     * Update user role.
     */
    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => 'required|in:admin,editor,user'
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Role user berhasil diperbarui.');
    }
}