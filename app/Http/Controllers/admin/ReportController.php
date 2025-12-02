<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // ==============================
    // HALAMAN UTAMA
    // ==============================
    public function index()
    {
        $totalPembayaran = Payment::sum('amount');
        $totalTransaksi  = Payment::count();

        return view('admin.reports.index', compact('totalPembayaran', 'totalTransaksi'));
    }


    // ==============================
    // EXPORT PDF (langsung download)
    // ==============================
    public function exportPdf()
    {
        $payments = Payment::with(['student', 'class.course'])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $payments->sum('amount');

        // Render HTML → PDF
        $html = view('admin.reports.print', compact('payments', 'total'))->render();

        $pdf = Pdf::loadHTML($html)
            ->setPaper('A4', 'portrait');

        return $pdf->download('laporan_pembayaran.pdf');
    }


    // ==============================
    // EXPORT CSV (dibuka Excel)
    // ==============================
    public function csv()
    {
        $filename = 'laporan_pembayaran.csv';

        $payments = Payment::with(['student', 'class.course'])
            ->orderBy('created_at', 'desc')
            ->get();

        $csv = "Tanggal,Siswa,Kelas,Metode,Status,Jumlah\n";

        foreach ($payments as $p) {

            $kelas = "-";
            if ($p->class && $p->class->course) {
                $kelas = $p->class->course->name." - ".$p->class->day;
            }

            $csv .=
                $p->created_at->format('Y-m-d') . "," .
                ($p->student->name ?? '-') . "," .
                $kelas . "," .
                $p->method . "," .
                $p->status . "," .
                $p->amount . "\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }
}
