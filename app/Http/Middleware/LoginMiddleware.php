<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LoginMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // kalau belum login
        if (!session()->has('user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
