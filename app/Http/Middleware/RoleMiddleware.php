<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa status login dan hak akses berdasarkan role.
     */
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        // Periksa apakah pengguna sudah login.
        if (
            !$request->session()->has('user') ||
            !$request->session()->has('role')
        ) {
            // Arahkan ke halaman login sesuai kelompok URL.
            if ($request->is('admin') || $request->is('admin/*')) {
                return redirect('/admin/login')
                    ->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($request->is('owner') || $request->is('owner/*')) {
                return redirect('/owner/login')
                    ->with('error', 'Silakan login terlebih dahulu.');
            }

            return redirect('/pembeli/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil role dari session.
        $currentRole = $request->session()->get('role');

        // Pastikan role pengguna sesuai dengan hak akses route.
        if (!in_array($currentRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}

