<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,kader,petugas'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        ActivityLog::record('created', 'User', $user->id, null, ['name' => $user->name, 'email' => $user->email, 'role' => $user->role], null, 'Menambah pengguna: ' . $user->name);
        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,kader,petugas'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);
        $old = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);
        ActivityLog::record('updated', 'User', $user->id, $old, ['name' => $user->name, 'email' => $user->email, 'role' => $user->role], null, 'Memperbarui pengguna: ' . $user->name);
        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun sendiri tidak dapat dihapus.');
        }
        $old = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role];
        $name = $user->name;
        $user->delete();
        ActivityLog::record('deleted', 'User', $old['id'] ?? null, $old, null, null, 'Menghapus pengguna: ' . $name);
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
