<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\ClassModel;
use App\Models\StudentClass;
use App\Models\Grade;
use App\Models\Payment;

class StatisticsController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        $statistics = $courses->map(function ($course) {

            // ==============================
            // 1. Cari semua kelas dalam kursus ini
            // ==============================
            $classIds = ClassModel::where('course_id', $course->id)->pluck('id');

            // ==============================
            // 2. Ambil semua siswa dalam kelas tersebut
            // ==============================
            $students = StudentClass::whereIn('class_id', $classIds)->pluck('student_id')->unique();

            $totalStudents = $students->count();

            // ==============================
            // 3. Hitung rata-rata nilai per siswa
            // ==============================
            $passed = 0;

            foreach ($students as $studentId) {

                // Ambil semua nilai siswa ini
                $grades = Grade::where('student_id', $studentId)->get();

                if ($grades->count() === 0) {
                    continue; // tidak punya nilai → tidak dihitung
                }

                // hitung rata-rata
                $average = $grades->avg('score');

                // Lulus jika rata-rata ≥ 75
                if ($average >= 75) {
                    $passed++;
                }
            }

            // ==============================
            // 4. Hitung persentase kelulusan
            // ==============================
            $passRate = $totalStudents > 0
                ? round(($passed / $totalStudents) * 100, 2)
                : 0;

            // ==============================
            // 5. Hitung pendapatan dari kursus ini
            // ==============================
            // 5. Hitung pendapatan dari kursus ini (berdasarkan class_id)
$totalRevenue = Payment::whereIn('class_id', $classIds)->sum('amount');


            return [
                'course_name'   => $course->name,
                'total_students'=> $totalStudents,
                'pass_rate'     => $passRate,
                'revenue'       => $totalRevenue,
            ];
        });

        return view('manager.statistics', compact('statistics'));
    }
}
