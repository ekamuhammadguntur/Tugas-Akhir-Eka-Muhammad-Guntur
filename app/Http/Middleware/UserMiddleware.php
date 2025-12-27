<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        if (session('user')['role'] !== 'user') {
            abort(403, 'Akses khusus user');
        }

        return $next($request);
    }
}
