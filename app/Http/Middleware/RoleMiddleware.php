<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles Daftar role yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum, redirect ke halaman login
            return redirect('login');
        }

        // 2. Ambil role dari pengguna yang sedang login
        $userRole = $request->user()->role;

        // 3. Cek apakah role pengguna ada di dalam daftar role yang diizinkan
        if (in_array($userRole, $roles)) {
            // Jika diizinkan, lanjutkan request
            return $next($request);
        }

        // 4. Jika tidak diizinkan, tampilkan halaman error 403 (Forbidden)
       return redirect('/');
    }
}
