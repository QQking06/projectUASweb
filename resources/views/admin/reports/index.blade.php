@extends('layouts.admin')
@section('title','Laporan Pembayaran')

@section('content')

<h3 class="mb-3" style="color:#1E1E1E;">Laporan Pembayaran</h3>
<p class="text-muted mb-4">Ekspor laporan transaksi pembayaran dalam format PDF/Excel.</p>

<div class="bg-white rounded-3 border p-4 mb-4" style="max-width:600px;">
    <h5 class="mb-3">Ringkasan Singkat</h5>
    <p>Total Transaksi: <strong>{{ $totalTransaksi }}</strong></p>
    <p>Total Pembayaran: <strong>Rp {{ number_format($totalPembayaran,0,',','.') }}</strong></p>
</div>

<div class="bg-white rounded-3 border p-4" style="max-width:600px;">
    <p class="text-muted mb-3">Ekspor laporan:</p>

    <div class="d-flex gap-3">

        <a href="{{ route('admin.reports.export.pdf') }}"
   class="btn"
   style="background:#4B6BFB;color:#fff;border-radius:12px;padding:12px 20px;">
    Export PDF
</a>

<a href="{{ route('admin.reports.export.csv') }}"
   class="btn"
   style="background:#E5E7EB;color:#111827;border-radius:12px;padding:12px 20px;">
    Export Excel (CSV)
</a>

    </div>
</div>

@endsection
