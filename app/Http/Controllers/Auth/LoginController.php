<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // Properti ini sekarang menjadi fallback jika method authenticated tidak digunakan.
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // Tampilkan pesan toast
        alert()->toast('Anda Login Sebagai ' . $user->name, 'success');

        // Periksa apakah pengguna adalah admin
        if ($user->is_admin == 1) {
            // Jika admin, arahkan ke dashboard admin
            return redirect('/admin/dashboard');
        }

        // Jika bukan admin (pengguna biasa), arahkan ke halaman utama
        return redirect('/');
    }
}