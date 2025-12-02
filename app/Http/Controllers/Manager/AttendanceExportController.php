<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceExportController extends Controller
{
    // =============================
    // EXPORT PDF
    // =============================
    public function exportPDF(Request $request)
    {
        $data = $this->getAttendanceReport($request);

        $html = view('manager.export.attendance-pdf', $data)->render();

        $pdf = Pdf::loadHTML($html);

        return $pdf->download('laporan_kehadiran.pdf');
    }

    // =============================
    // EXPORT EXCEL (CSV)
    // =============================
    public function exportExcel(Request $request)
    {
        $data = $this->getAttendanceReport($request);

        $csv  = "Kelas,Total Pertemuan,Hadir,Tidak Hadir,Persentase\n";

        foreach ($data['reports'] as $row) {
            $csv .= "{$row['class_name']},{$row['total_meetings']},{$row['hadir']},{$row['tidak_hadir']},{$row['percentage']}%\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename=laporan_kehadiran.csv');
    }

    // ======================================================
    // FUNGSI REUSABLE (ambil data laporan yg sama dgn index)
    // ======================================================
    private function getAttendanceReport(Request $request)
    {
        $selectedMonth   = $request->get('month');
        $selectedCourseId = $request->get('course_id');

        $attendanceQuery = Attendance::with(['class.course'])
            ->when($selectedMonth, function ($q) use ($selectedMonth) {
                $q->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$selectedMonth]);
            });

        if ($selectedCourseId) {
            $attendanceQuery->whereHas('class', fn($q) => $q->where('course_id', $selectedCourseId));
        }

        $attendances = $attendanceQuery->get();
        $grouped     = $attendances->groupBy('class_id');

        $reports = $grouped->map(function ($items) {

            $class = $items->first()->class;

            // Total pertemuan (tgl unik)
            $totalMeetings = $items->pluck('date')->unique()->count();

            $hadir       = $items->where('status', 'hadir')->count();
            $tidakHadir  = $items->where('status', '!=', 'hadir')->count();
            $total       = $items->count();
            $percentage  = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

            // Nama kelas
            $className = 'Kelas';
            if ($class) {
                $courseName = $class->course->name ?? 'Kelas';
                $className = "{$courseName} - {$class->day} ({$class->room})";
            }

            return [
                'class_name'     => $className,
                'total_meetings' => $totalMeetings,
                'hadir'          => $hadir,
                'tidak_hadir'    => $tidakHadir,
                'percentage'     => $percentage,
            ];
        })->values();

        return [
            'reports' => $reports,
            'filter_month'  => $selectedMonth,
            'filter_course' => $selectedCourseId,
        ];
    }
}
