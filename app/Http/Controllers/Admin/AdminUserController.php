<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string|in:user,admin',
            'status' => 'required|string|in:active,banned,pending',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    public function toggleBan(User $user)
    {
        $user->status = $user->status === 'banned' ? 'active' : 'banned';
        $user->save();
        return back()->with('success', 'User status updated.');
    }

    public function promote(User $user)
    {
        $user->role = 'admin';
        $user->save();
        return back()->with('success', 'User promoted to admin.');
    }

    public function demote(User $user)
    {
        $user->role = 'user';
        $user->save();
        return back()->with('success', 'User demoted to regular user.');
    }
}
