<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        // Jika belum ada row, buat 1 default
        if (!$setting) {
            $setting = Setting::create([
                'school_name' => 'Sekolah Musik Harmony'
            ]);
        }

        $admin = auth()->user();

        return view('admin.settings.index', compact('setting', 'admin'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name' => 'required|max:255',
            'school_address' => 'nullable|max:500',
            'school_phone' => 'nullable|max:50',
            'name' => 'required|max:255',
            'email' => 'required|email',
        ]);

        // Update data sekolah
        $setting = Setting::first();
        $setting->update([
            'school_name'   => $request->school_name,
            'school_address'=> $request->school_address,
            'school_phone'  => $request->school_phone,
        ]);

        // Update data admin
        $admin = auth()->user();
        $admin->name = $request->name;
        $admin->email = $request->email;

        // Jika password diisi, ubah password
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
