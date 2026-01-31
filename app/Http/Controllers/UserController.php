<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of all users (Superadmin only).
     */
    public function index()
    {
        $this->authorize('is-superadmin');
        $users = User::all();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user (Superadmin only).
     */
    public function create()
    {
        $this->authorize('is-superadmin');
        return view('users.create');
    }

    /**
     * Store a newly created user in database (Superadmin only).
     */
    public function store(Request $request)
    {
        $this->authorize('is-superadmin');
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:superadmin,user'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified user (Superadmin only).
     */
    public function show(User $user)
    {
        $this->authorize('is-superadmin');
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user (Superadmin only).
     */
    public function edit(User $user)
    {
        $this->authorize('is-superadmin');
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in database (Superadmin only).
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('is-superadmin');
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:superadmin,user'],
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user from database (Superadmin only).
     */
    public function destroy(User $user)
    {
        $this->authorize('is-superadmin');
        
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
