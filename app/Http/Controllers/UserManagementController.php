<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'office_access' => ['required', Rule::in(['all', 'Jakarta', 'Surabaya'])],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'office_access' => $validated['office_access'],
            'can_view_charts' => $request->boolean('can_view_charts'),
            'can_view_table' => $request->boolean('can_view_table'),
            'can_view_components' => $request->boolean('can_view_components'),
            'can_manage_users' => $request->boolean('can_manage_users'),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'office_access' => ['required', Rule::in(['all', 'Jakarta', 'Surabaya'])],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'office_access' => $validated['office_access'],
            'can_view_charts' => $request->boolean('can_view_charts'),
            'can_view_table' => $request->boolean('can_view_table'),
            'can_view_components' => $request->boolean('can_view_components'),
            'can_manage_users' => $request->boolean('can_manage_users'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }
        if ($request->user()->id === $user->id && ! $data['can_manage_users']) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat mencabut akses User Management dari akun sendiri.');
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Data dan hak akses user berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}