<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use App\Models\ClassModel;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /* ============================
            1. TOTAL PENDAPATAN
        ============================= */
        $totalPendapatan = Payment::where('status', 'Lunas')
            ->sum('amount');


        /* ============================
            2. TOTAL SISWA AKTIF
        ============================= */
        $totalSiswa = User::where('role', 'siswa')
            ->where('status', 'Aktif')
            ->count();


        /* ============================
            3. KURSUS TERPOPULER
               (kelas dengan jumlah siswa terbanyak)
        ============================= */
        $popularClass = ClassModel::select('classes.*')
            ->leftJoin('student_class', 'student_class.class_id', '=', 'classes.id')
            ->selectRaw('COUNT(student_class.student_id) as total')
            ->groupBy(
                'classes.id',
                'classes.course_id',
                'classes.instructor_id',
                'classes.name',
                'classes.day',
                'classes.start_time',
                'classes.end_time',
                'classes.room',
                'classes.created_at',
                'classes.updated_at',
                'classes.deleted_at'
            )
            ->orderByDesc('total')
            ->first();


        return view('manager.dashboard', [
            'totalPendapatan' => $totalPendapatan ?? 0,
            'totalSiswa'      => $totalSiswa ?? 0,
            'popularClass'    => $popularClass
        ]);
    }
}
