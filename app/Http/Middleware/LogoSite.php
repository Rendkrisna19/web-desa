<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use App\Models\Situs;
use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogoSite
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $situs = Situs::find(1);
        $kontak = Kontak::find(1);
        $user = Auth::user(); // Ambil user yang sedang login

        // Pastikan situs dan kontak tidak null
        if ($situs) {
            View::share('logo', $situs);
            View::share('nm_desa', $situs->nm_desa);
            View::share('kecamatan', $situs->kecamatan);
            View::share('kabupaten', $situs->kabupaten);
            View::share('provinsi', $situs->provinsi);
            View::share('kode_pos', $situs->kode_pos);
        }

        if ($kontak) {
            View::share('no_hp', $kontak->no_hp);
            View::share('email', $kontak->email);
        }

        // Cek apakah user sedang login
        if ($user) {
            View::share('foto', $user);
        } else {
            View::share('foto', null); // atau default user
        }

        return $next($request);
    }
}
