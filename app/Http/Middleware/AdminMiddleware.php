<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        if (session('user')['role'] !== 'admin') {
            abort(403, 'Akses khusus admin');
        }

        return $next($request);
    }
}
