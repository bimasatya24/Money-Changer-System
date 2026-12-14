<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua kasir dan admin.
     */
    public function index()
    {
        // Mengambil semua user staf untuk ditampilkan di halaman manajemen user admin
        $users = User::whereIn('role', ['admin', 'kasir'])
            ->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan formulir tambah pengguna baru.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Menyimpan pengguna baru ke database (Aksi Tambah Pengguna).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,kasir'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    /**
     * Menghapus pengguna dari database (Aksi Mengurangkan Pengguna).
     */
    public function destroy(User $user)
    {
        // Mencegah admin menghapus dirinya sendiri
        if (Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif!']);
        }

        User::destroy($user->id);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus dari sistem.');
    }
}
