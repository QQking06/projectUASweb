<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsInstructor
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (strtolower(auth()->user()->role) !== 'instruktur') {
            return redirect('/login')
                ->with('error', 'Akses hanya untuk Instruktur.');
        }

        return $next($request);
    }
}
