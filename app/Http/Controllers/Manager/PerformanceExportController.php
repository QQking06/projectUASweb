<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Grade;
use App\Models\StudentClass;
use Illuminate\Http\Request;

class PerformanceExportController extends Controller
{
    // ================================================================
    // EXPORT PDF
    // ================================================================
    public function exportPDF()
    {
        $data = $this->getPerformanceData();

        $html = view('manager.export.performance-pdf', compact('data'))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

        return $pdf->download('kinerja_instruktur.pdf');
    }

    // ================================================================
    // EXPORT EXCEL (CSV)
    // ================================================================
    public function exportExcel()
    {
        $data = $this->getPerformanceData();

        $fileName = "kinerja_instruktur.csv";

        $csv = "Nama,Kursus,Jumlah Siswa,Nilai Rata-rata,Rating\n";

        foreach ($data as $row) {
            $csv .= "{$row['name']},{$row['course']},{$row['students']},{$row['average_score']},{$row['rating']}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }

    // ================================================================
    // FUNGSI PENGAMBILAN DATA (samakan dengan Controller utama)
    // ================================================================
    private function getPerformanceData()
    {
        $instructors = User::where('role', 'instruktur')->get();

        $data = [];

        foreach ($instructors as $ins) {

            $totalStudents = StudentClass::whereIn(
                'class_id',
                $ins->taughtClasses->pluck('id')
            )->count();

            $scores = Grade::where('instructor_id', $ins->id)->pluck('score');

            $avgScore = $scores->count() > 0 ? round($scores->avg(), 2) : '-';

            $rating = '-';
            if ($avgScore !== '-') {
                if ($avgScore >= 85) $rating = "A (Sangat Baik)";
                elseif ($avgScore >= 70) $rating = "B (Baik)";
                elseif ($avgScore >= 55) $rating = "C (Cukup)";
                else $rating = "D (Kurang)";
            }

            $course = $ins->taughtClasses->first()?->course?->name ?? '-';

            $data[] = [
                'name' => $ins->name,
                'course' => $course,
                'students' => $totalStudents,
                'average_score' => $avgScore,
                'rating' => $rating,
            ];
        }

        return $data;
    }
}
