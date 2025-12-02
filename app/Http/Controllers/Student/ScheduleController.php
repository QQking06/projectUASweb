<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        // Ambil semua kelas yang diikuti siswa
        $classes = Auth::user()
            ->studentClasses()              // relasi ke student_class
            ->with(['class.course', 'class.instructor'])
            ->get()
            ->pluck('class');              // hanya ambil objek class

        return view('student.schedule', compact('classes'));
    }
}
