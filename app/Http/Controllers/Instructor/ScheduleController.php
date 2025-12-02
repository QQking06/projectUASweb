<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['course', 'studentClasses'])
            ->where('instructor_id', Auth::id())
            ->orderBy('day')
            ->get();

        return view('instructor.schedule.index', compact('classes'));
    }
}
