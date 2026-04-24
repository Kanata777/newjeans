<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware IsAdmin
 * Memastikan hanya admin yang bisa mengakses halaman admin
 * Jika bukan admin, diarahkan ke /home
 */

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->is_admin == 1) {
            return $next($request);
        }
        return redirect('/home');
    }
}
