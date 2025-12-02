<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index()
    {
        // Ambil semua nilai milik siswa yang sedang login
        $grades = Grade::where('student_id', Auth::id())
            ->orderBy('week', 'asc')
            ->get();

        return view('student.grades', compact('grades'));
    }
}
