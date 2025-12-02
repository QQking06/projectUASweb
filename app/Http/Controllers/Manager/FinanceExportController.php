<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class FinanceExportController extends Controller
{
    // ================================================================
    // EXPORT PDF
    // ================================================================
    public function exportPDF(Request $request)
    {
        $reports = Payment::selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') AS bulan,
                SUM(amount) AS total_pendapatan,
                SUM(CASE WHEN method = 'transfer' THEN amount ELSE 0 END) AS total_transfer,
                SUM(CASE WHEN method = 'cash' THEN amount ELSE 0 END) AS total_cash,
                COUNT(*) AS total_transaksi
            ")
            ->groupBy('bulan')
            ->orderBy('bulan','desc')
            ->get();

        // Render view export PDF
        $html = view('manager.export.finance-pdf', compact('reports'))->render();

        // Gunakan DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);

        return $pdf->download('laporan_keuangan.pdf');
    }


    // ================================================================
    // EXPORT EXCEL (CSV)
    // ================================================================
    public function exportExcel()
    {
        $fileName = "laporan_keuangan.csv";

        $reports = Payment::selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') AS bulan,
                SUM(amount) AS total_pendapatan,
                SUM(CASE WHEN method = 'transfer' THEN amount ELSE 0 END) AS total_transfer,
                SUM(CASE WHEN method = 'cash' THEN amount ELSE 0 END) AS total_cash,
                COUNT(*) AS total_transaksi
            ")
            ->groupBy('bulan')
            ->orderBy('bulan','desc')
            ->get();

        // HEADER CSV
        $csvData = "Bulan,Total Pendapatan,Transfer,Tunai,Total Transaksi\n";

        foreach ($reports as $r) {
            $csvData .= "{$r->bulan},{$r->total_pendapatan},{$r->total_transfer},{$r->total_cash},{$r->total_transaksi}\n";
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename={$fileName}");
    }
}
