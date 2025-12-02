@extends('layouts.manager')

@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan Keuangan')

@section('content')

<style>
    .card-soft {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 22px;
        transition: .2s;
    }
    .card-soft:hover { background: #fafafa; }
    .table-finance th {
        background: #f3f4f6;
        font-weight: 600;
        color: #374151;
    }
</style>


{{-- ============================
        HEADER
=============================== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold">Laporan Keuangan</h4>

    <div class="d-flex gap-2">
        <a href="{{ route('manager.finance.export.pdf') }}" class="btn text-white px-3"
           style="background:#4B6BFB; border-radius:10px;">
           Ekspor PDF
        </a>

        <a href="{{ route('manager.finance.export.excel') }}" class="btn btn-light px-3"
           style="border-radius:10px; border:1px solid #d1d5db;">
           Ekspor Excel
        </a>
    </div>
</div>


{{-- ============================
        FILTER FORM
=============================== --}}
<div class="card-soft mb-4">

    <h6 class="fw-semibold mb-3">Filter Laporan</h6>

    <form method="GET">

        <div class="row g-3">

            {{-- FILTER BULAN --}}
            <div class="col-md-6">
                <label class="form-label small text-secondary">Filter Bulan</label>
                <input type="month" name="month" class="form-control"
                       value="{{ $selectedMonth }}">
            </div>

            {{-- FILTER KURSUS --}}
            <div class="col-md-6">
                <label class="form-label small text-secondary">Filter Kursus</label>
                <select name="course" class="form-select" style="border-radius:12px;">
                    <option value="">Semua Kursus</option>

                    @foreach($courses as $c)
                        <option value="{{ $c->id }}"
                            {{ $selectedCourse == $c->id ? 'selected' : '' }}>
                            {{ $c->course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <button class="btn btn-primary mt-3">Terapkan Filter</button>

    </form>
</div>


{{-- ============================
        TABEL LAPORAN
=============================== --}}
<div class="card-soft">

    <h6 class="fw-semibold mb-3">Ringkasan Keuangan</h6>

    <div class="table-responsive">
        <table class="table table-bordered table-finance align-middle">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Total Pendapatan</th>
                    <th>Transfer</th>
                    <th>Tunai</th>
                    <th>Total Transaksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($reports as $item)
                    <tr>
                        <td>{{ date('F Y', strtotime($item->bulan.'-01')) }}</td>

                        <td>Rp {{ number_format($item->total_pendapatan,0,',','.') }}</td>
                        <td>Rp {{ number_format($item->total_transfer,0,',','.') }}</td>
                        <td>Rp {{ number_format($item->total_cash,0,',','.') }}</td>
                        <td>{{ $item->total_transaksi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">
                            Belum ada data laporan.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection
