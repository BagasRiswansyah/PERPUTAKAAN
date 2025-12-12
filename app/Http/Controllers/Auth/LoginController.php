<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;   // ← WAJIB DITAMBAHKAN

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Redirect berdasarkan role setelah login
     */
    protected function authenticated()
    {
        if (Auth::user()->role == 'admin') {
            return redirect('/home');
        }
        
        if (Auth::user()->role == 'user') {
            return redirect()->route('user.baca.buku');
        }
        // if (Auth::user()->role == 'user') {
        //     return redirect('/buku_digital');
        // }
    }
}


    // protected function authenticated()
    // {
    //     if (auth()->user()->role === 'admin') {
    //         return redirect('/home');
    //     }

    //     return redirect('/home');
    // }
//     protected function authenticated()
// {
//     if (Auth::user()->role == 'admin') {
//         return redirect('/home');
//     }

//     if (Auth::user()->role == 'user') {
//         return redirect('/buku_digital');
//     }
// }

//     protected function authenticated($request, $user)
// {
//     if ($user->role === 'admin') {
//         return redirect('/admin/dashboard');
//     }

//     return redirect('/user/dashboard');
// }



