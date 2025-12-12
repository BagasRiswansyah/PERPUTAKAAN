<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if ($role !== null && Auth::user()->role !== $role) {
            return redirect()->route('home')->with('error', 'Tidak punya akses!');
        }

        return $next($request);
    }
}
