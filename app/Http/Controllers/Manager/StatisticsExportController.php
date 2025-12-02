<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ClassModel;
use App\Models\StudentClass;
use App\Models\Grade;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class StatisticsExportController extends Controller
{
    // =====================================================
    // 🔥 METHOD UNTUK MENGAMBIL DATA STATISTIK (REUSABLE)
    // =====================================================
    private function getStatistics()
    {
        $courses = Course::all();

        return $courses->map(function ($course) {

            // Ambil semua kelas dari kursus ini
            $classIds = ClassModel::where('course_id', $course->id)->pluck('id');

            // Ambil semua siswa di kelas-kelas tersebut
            $students = StudentClass::whereIn('class_id', $classIds)
                ->pluck('student_id')
                ->unique();

            $totalStudents = $students->count();

            // Hitung kelulusan
            $passed = 0;

            foreach ($students as $studentId) {

                $grades = Grade::where('student_id', $studentId)->get();

                if ($grades->count() === 0) {
                    continue;
                }

                $avg = $grades->avg('score');

                if ($avg >= 75) {
                    $passed++;
                }
            }

            $passRate = $totalStudents > 0
                ? round(($passed / $totalStudents) * 100, 2)
                : 0;

            // Pendapatan berdasarkan kelas
            $totalRevenue = Payment::whereIn('class_id', $classIds)->sum('amount');

            return [
                'course_name'    => $course->name,
                'total_students' => $totalStudents,
                'pass_rate'      => $passRate,
                'revenue'        => $totalRevenue,
            ];
        });
    }

    // =====================================================
    // 📄 EXPORT PDF
    // =====================================================
    public function exportPDF()
    {
        $statistics = $this->getStatistics();

        $html = view('manager.export.statistics-pdf', compact('statistics'))->render();

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'portrait');

        return $pdf->download('statistik_kursus.pdf');
    }

    // =====================================================
    // 📊 EXPORT EXCEL (CSV)
    // =====================================================
    public function exportExcel()
    {
        $statistics = $this->getStatistics();
        $fileName = "statistik_kursus.csv";

        // HEADER CSV
        $csv = "Kursus,Jumlah Siswa,Tingkat Kelulusan,Pendapatan\n";

        foreach ($statistics as $item) {
            $csv .=
                "{$item['course_name']}," .
                "{$item['total_students']}," .
                "{$item['pass_rate']}%," .
                "{$item['revenue']}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }
}
