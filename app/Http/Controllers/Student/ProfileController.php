<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // === TAMPILKAN PROFIL ===
    public function index()
    {
        $user = Auth::user();

        return view('student.profile', compact('user'));
    }

    // === TAMPILKAN FORM EDIT ===
    public function edit()
    {
        $user = Auth::user();

        return view('student.profile-edit', compact('user'));
    }

    // === PROSES UPDATE PROFIL ===
    public function update(Request $request)
    {
        $user = Auth::user();

        // VALIDASI
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|min:6',
        ]);

        // UPDATE DATA
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // Jika password ada → update
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save(); // Simpan

        return redirect()
            ->route('student.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
