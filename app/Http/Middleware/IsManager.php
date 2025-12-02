<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsManager
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== 'manajer') {
            Auth::logout();
            return redirect('/login')->withErrors([
                'role' => 'Anda tidak memiliki akses sebagai manajer.'
            ]);
        }

        return $next($request);
    }
}
