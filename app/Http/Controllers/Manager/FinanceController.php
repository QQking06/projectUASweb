<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        // Ambil daftar kursus untuk dropdown filter
        $courses = ClassModel::with('course')
            ->select('id', 'course_id')
            ->get();

        // Filter
        $selectedMonth = $request->month;
        $selectedCourse = $request->course;

        // Query laporan
        $reports = Payment::query()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') AS bulan"),
                DB::raw("SUM(amount) AS total_pendapatan"),
                DB::raw("SUM(CASE WHEN method = 'transfer' THEN amount ELSE 0 END) AS total_transfer"),
                DB::raw("SUM(CASE WHEN method = 'cash' THEN amount ELSE 0 END) AS total_cash"),
                DB::raw("COUNT(*) AS total_transaksi")
            )
            ->when($selectedMonth, function ($q) use ($selectedMonth) {
                $q->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$selectedMonth]);
            })
            ->when($selectedCourse, function ($q) use ($selectedCourse) {
                $q->where('class_id', $selectedCourse);
            })
            ->groupBy('bulan')
            ->orderBy('bulan', 'desc')
            ->get();

        return view('manager.finance', [
            'reports'       => $reports,
            'courses'       => $courses,
            'selectedMonth' => $selectedMonth,
            'selectedCourse'=> $selectedCourse
        ]);
    }
}
