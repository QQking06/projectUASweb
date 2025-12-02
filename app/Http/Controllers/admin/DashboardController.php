<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalUsers        = User::count();
        $totalInstruktur   = User::where('role', 'Instruktur')->count();
        $totalCourses      = Course::count();
        $totalPayments     = Payment::sum('amount');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalInstruktur',
            'totalCourses',
            'totalPayments'
        ));
    }
}
