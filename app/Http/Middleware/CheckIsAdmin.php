<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Jangan lupa import Auth
use Symfony\Component\HttpFoundation\Response;

class CheckIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah pengguna sudah login DAN apakah dia adalah admin (is_admin == 1)
        if (Auth::check() && Auth::user()->is_admin == 1) {
            // 2. Jika ya, izinkan akses ke halaman berikutnya
            return $next($request);
        }

        // 3. Jika tidak, redirect ke halaman utama dengan pesan error
        return redirect('/')->with('error', 'Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}