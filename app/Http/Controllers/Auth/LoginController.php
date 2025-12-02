<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'role'     => 'required'
        ]);

        // Auth hanya cek EMAIL + PASSWORD
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.'
            ]);
        }

        $user = Auth::user();

        // Validasi ROLE dari dropdown harus sama dgn role di database
        if (strtolower($request->role) !== strtolower($user->role)) {
            Auth::logout();
            return back()->withErrors([
                'role' => 'Peran tidak sesuai dengan akun.'
            ]);
        }

        // Redirect sesuai ROLE
        return match ($user->role) {
            'admin'      => redirect()->route('admin.dashboard'),
            'instruktur' => redirect()->route('instructor.schedule'),
            'siswa'      => redirect('/student/dashboard'),
            'manajer' => redirect('/manager/dashboard'),
            default      => redirect('/login')->withErrors([
                'role' => 'Role tidak valid.'
            ]),
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
