<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class TeachingHistoryController extends Controller
{
    public function index()
    {
        // Ambil semua kelas milik instruktur
        $classes = ClassModel::with(['course', 'studentClasses'])
            ->where('instructor_id', Auth::id())
            ->orderBy('day', 'asc')
            ->get();

        return view('instructor.history.index', compact('classes'));
    }
}
