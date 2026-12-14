<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =========================
<<<<<<< HEAD
<<<<<<< HEAD
    // LOGIN STAF (ADMIN & KASIR)
=======
    // LOGIN ADMIN
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
    // LOGIN ADMIN
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    // =========================
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginType = filter_var($request->username, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'name';

        if (Auth::attempt([
            $loginType => $request->username,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
<<<<<<< HEAD
<<<<<<< HEAD
            $user = Auth::user();

            if ($user->role === 'kasir') {
                return redirect()->intended(route('dashboard'));
            }

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.index'));
            }

            // Jika role customer mencoba login di admin login
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'login_error' => __('Akun ini adalah akun pelanggan. Silakan gunakan halaman login pelanggan.'),
            ]);
=======

            return redirect()->intended('/admin');
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======

            return redirect()->intended('/admin');
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        }

        return back()->withErrors([
            'login_error' => __('Username atau Password salah.'),
        ]);
    }

    // =========================
    // REGISTRASI PELANGGAN
    // =========================
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => __('Kolom nama wajib diisi.'),
            'name.unique' => __('Nama sudah digunakan.'),
            'password.required' => __('Kolom password wajib diisi.'),
            'password.min' => __('Password minimal harus 8 karakter.'),
        ]);

        User::create([
            'name' => $validated['name'],
            'password' => $validated['password'],
<<<<<<< HEAD
<<<<<<< HEAD
            'role' => 'customer',
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        ]);

        return redirect()
            ->route('customer.login')
            ->with('success', __('Akun berhasil dibuat. Silakan masuk.'));
    }

    // =========================
    // LOGIN PELANGGAN
    // =========================
    public function customerLogin(Request $request)
    {
        $credentials = $request->validate([
            'name' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('customer.ktp');
        }

        return back()->withErrors([
            'login_error' => __('Nama atau Password salah.'),
        ])->onlyInput('name');
    }

    // =========================
<<<<<<< HEAD
<<<<<<< HEAD
    // LOGOUT
    // =========================
    public function customerLogout(Request $request)
    {
        $isStaff = Auth::check() && in_array(Auth::user()->role, ['admin', 'kasir']);

=======
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    // LOGOUT PELANGGAN
    // =========================
    public function customerLogout(Request $request)
    {
<<<<<<< HEAD
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

<<<<<<< HEAD
<<<<<<< HEAD
        if ($isStaff) {
            return redirect()->route('login');
        }

=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
        return redirect()->route('pemesanan-valas');
    }
}
