<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        // 1. Ambil kelas aktif (ambil kelas pertama)
        $activeClass = Auth::user()
            ->studentClasses()
            ->with('class.course')
            ->first()
            ->class ?? null;

        // 2. Nilai rata-rata
        $avgScore = Auth::user()
            ->grades()
            ->avg('score');
            $avgScore = $avgScore ? round($avgScore, 2) : null;

        // 3. Pembayaran terakhir
        $lastPayment = Auth::user()
            ->payments()
            ->orderBy('created_at', 'desc')
            ->first();

        return view('student.dashboard', compact(
            'activeClass',
            'avgScore',
            'lastPayment'
        ));
    }
}
