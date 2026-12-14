<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    /**
     * Memastikan hanya staf (Admin & Kasir) yang dapat mengakses halaman operasional kasir dan backoffice.
     * Pelanggan / user biasa dilarang keras mengakses.
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        // 1. Jika belum login, arahkan ke login staf
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Jika user adalah pelanggan / user biasa (bukan admin dan bukan kasir)
        if ($user->role === 'customer' || ! in_array($user->role, ['admin', 'kasir'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('Akses ditolak. Halaman ini hanya untuk staf kasir dan administrator.'),
                ], 403);
            }

            return redirect()
                ->route('pemesanan-valas')
                ->with('error', __('Akses ditolak! Akun Anda adalah akun pelanggan (user biasa) dan tidak memiliki izin untuk mengakses halaman staf kasir atau admin.'));
        }

        // 3. Jika rute secara spesifik hanya untuk 'admin'
        if ($role === 'admin' && $user->role !== 'admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => __('Akses ditolak. Halaman ini hanya untuk Administrator.'),
                ], 403);
            }

            return redirect()
                ->route('dashboard')
                ->with('error', __('Akses ditolak! Halaman ini hanya dapat diakses oleh Administrator.'));
        }

        return $next($request);
    }
}
