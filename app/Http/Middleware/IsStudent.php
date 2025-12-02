<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsStudent
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== 'siswa') {
            return redirect('/login')->withErrors(['Anda tidak memiliki akses sebagai siswa.']);
        }

        return $next($request);
    }
}
