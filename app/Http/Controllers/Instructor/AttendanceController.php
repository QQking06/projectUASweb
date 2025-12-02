<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\Attendance;
use App\Models\StudentClass;
use Carbon\Carbon;
use Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $instructorId = Auth::id();

        // Ambil kelas yang diajar instruktur
        $classes = ClassModel::where('instructor_id', $instructorId)->get();

        $students = [];

        // Jika class dipilih → tampilkan siswa
        if ($request->class_id) {
            $students = StudentClass::where('class_id', $request->class_id)
                ->with('student')
                ->get()
                ->pluck('student');
        }

        return view('instructor.attendance', compact('classes', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'status' => 'required|array'
        ]);

        $date = Carbon::today()->format('Y-m-d');

        foreach ($request->status as $studentId => $status) {

            // CEK: sudah absen hari ini?
            $exist = Attendance::where('class_id', $request->class_id)
                ->where('student_id', $studentId)
                ->where('date', $date)
                ->first();

            if (!$exist) {
                Attendance::create([
                    'class_id'  => $request->class_id,
                    'student_id'=> $studentId,
                    'date'      => $date,
                    'status'    => $status
                ]);
            }
        }

        return redirect()->back()->with('success', 'Absensi berhasil disimpan.');
    }
}
