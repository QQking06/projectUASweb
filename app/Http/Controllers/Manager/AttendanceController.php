<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Course;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // ==========================
        // 1. Siapkan daftar bulan dari data absensi
        // ==========================
        $monthsRaw = Attendance::selectRaw("DATE_FORMAT(date, '%Y-%m') as ym")
            ->distinct()
            ->orderBy('ym', 'desc')
            ->pluck('ym');

        $months = [];
        $selectedMonth = $request->get('month');

        if ($monthsRaw->isNotEmpty()) {

            // Kalau belum pilih bulan → default ke bulan terbaru yang ada datanya
            if (!$selectedMonth) {
                $selectedMonth = $monthsRaw->first();
            }

            $months = $monthsRaw->map(function ($ym) {
                return [
                    'value' => $ym, // contoh: 2025-01
                    'label' => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y'),
                ];
            });
        }

        // ==========================
        // 2. Siapkan daftar kursus untuk filter
        // ==========================
        $courses = Course::orderBy('name')->get();
        $selectedCourseId = $request->get('course_id');

        // ==========================
        // 3. Ambil rekap kehadiran per kelas
        // ==========================
        $reports = collect();

        if ($selectedMonth) {
            $attendanceQuery = Attendance::with(['class.course'])
                ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$selectedMonth]);

            if ($selectedCourseId) {
                $attendanceQuery->whereHas('class', function ($q) use ($selectedCourseId) {
                    $q->where('course_id', $selectedCourseId);
                });
            }

            $attendances = $attendanceQuery->get();

            // Group berdasarkan kelas
            $grouped = $attendances->groupBy('class_id');

            $reports = $grouped->map(function ($items) {

                $class = $items->first()->class;

                // Total pertemuan = jumlah tanggal berbeda untuk kelas ini
                $totalMeetings = $items->pluck('date')->unique()->count();

                // Total record hadir/tidak hadir (per siswa per pertemuan)
                $hadir = $items->where('status', 'hadir')->count();
                $tidakHadir = $items->where('status', '!=', 'hadir')->count();

                $totalRecords = $items->count();
                $percentage = $totalRecords > 0
                    ? round(($hadir / $totalRecords) * 100, 2)
                    : 0;

                // Nama kelas untuk ditampilkan
                $className = 'Kelas';
                if ($class) {
                    $courseName = $class->course->name ?? 'Kelas';
                    $className = $courseName . ' - ' . ($class->day ?? '-') . ' (' . ($class->room ?? '-') . ')';
                }

                return [
                    'class_name'     => $className,
                    'total_meetings' => $totalMeetings,
                    'hadir'          => $hadir,
                    'tidak_hadir'    => $tidakHadir,
                    'percentage'     => $percentage,
                ];
            })->values();
        }

        return view('manager.attendance', [
            'months'          => $months,
            'selectedMonth'   => $selectedMonth,
            'courses'         => $courses,
            'selectedCourseId'=> $selectedCourseId,
            'reports'         => $reports,
        ]);
    }
}
