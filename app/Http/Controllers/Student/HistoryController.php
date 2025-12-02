<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Grade;

class HistoryController extends Controller
{
    public function index()
    {
        // Ambil semua kelas yang pernah diikuti siswa
        $history = Auth::user()
            ->studentClasses()
            ->with(['class.course', 'class.instructor'])
            ->get();

        // Ambil nilai akhir untuk setiap kelas
        $grades = Grade::where('student_id', Auth::id())
            ->get()
            ->groupBy('class_id'); // nanti kita ambil rata-rata atau nilai terakhir

        return view('student.history', compact('history', 'grades'));
    }
}
