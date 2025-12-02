<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
        // Ambil row settings pertama
        $setting = Setting::first();

        return view('manager.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name'    => 'required|string|max:255',
            'school_address' => 'nullable|string',
            'school_phone'   => 'nullable|string|max:255',
        ]);

        $setting = Setting::first();

        if (!$setting) {
            return back()->with('error', 'Data pengaturan tidak ditemukan.');
        }

        $setting->update([
            'school_name'    => $request->school_name,
            'school_address' => $request->school_address,
            'school_phone'   => $request->school_phone,
        ]);

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
