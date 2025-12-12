<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class AuthenticateWithMessage extends Middleware
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }

    public function handle($request, \Closure $next, ...$guards)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('warning', 'Harus login terlebih dahulu untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
