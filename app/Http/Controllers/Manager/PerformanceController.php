<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Grade;
use App\Models\ClassModel;
use App\Models\StudentClass;
use Illuminate\Support\Facades\DB;


class PerformanceController extends Controller
{
    public function index()
    {
        // Ambil semua instruktur
        $instructors = User::where('role', 'instruktur')->get();

        $data = [];

        foreach ($instructors as $ins) {

            // Hitung jumlah siswa dari kelas yang diajar instruktur
            $totalStudents = StudentClass::whereIn(
                'class_id',
                $ins->taughtClasses->pluck('id')
            )->count();

            // Ambil nilai yg diberikan oleh instruktur
            $scores = Grade::where('instructor_id', $ins->id)->pluck('score');

            $avgScore = $scores->count() > 0 ? round($scores->avg(), 2) : null;

            // Tentukan rating sederhana berdasarkan nilai rata-rata
            $rating = null;
            if ($avgScore) {
                if ($avgScore >= 85) $rating = "A (Sangat Baik)";
                elseif ($avgScore >= 70) $rating = "B (Baik)";
                elseif ($avgScore >= 55) $rating = "C (Cukup)";
                else $rating = "D (Kurang)";
            }

            // Kursus utama instruktur
            $course = $ins->taughtClasses->first()?->course?->name ?? '-';

            // Push data
            $data[] = [
                'name' => $ins->name,
                'course' => $course,
                'students' => $totalStudents,
                'average_score' => $avgScore,
                'rating' => $rating,
            ];
        }

        return view('manager.performance', compact('data'));
    }

}
