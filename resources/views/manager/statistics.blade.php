@extends('layouts.manager')

@section('title', 'Statistik Kursus')
@section('page_title', 'Statistik Kursus')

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

    .table-stat th {
        background: #f3f4f6;
        font-weight: 600;
        color: #374151;
    }
</style>

{{-- =======================
     HEADER + BUTTON EXPORT
========================== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold">Statistik Kursus</h4>

    <div class="d-flex gap-2">

        {{-- EKSPOR PDF --}}
        <form action="{{ route('manager.statistics.export.pdf') }}" method="GET">
            <button type="submit" class="btn text-white px-3"
                    style="background:#4B6BFB; border-radius:10px;">
                Ekspor PDF
            </button>
        </form>

        {{-- EKSPOR EXCEL --}}
        <form action="{{ route('manager.statistics.export.excel') }}" method="GET">
            <button type="submit" class="btn btn-light px-3"
                    style="border-radius:10px; border:1px solid #d1d5db;">
                Ekspor Excel
            </button>
        </form>

    </div>
</div>

{{-- =======================
     TABEL STATISTIK KURSUS
========================== --}}
<div class="card-soft">

    <h6 class="fw-semibold mb-3">Statistik Kursus</h6>

    <div class="table-responsive">
        <table class="table table-bordered table-stat align-middle">
            <thead>
                <tr>
                    <th>Kursus</th>
                    <th>Jumlah Siswa</th>
                    <th>Tingkat Kelulusan</th>
                    <th>Pendapatan</th>
                </tr>
            </thead>
            <tbody>

    @forelse ($statistics as $item)
        <tr>
            <td>{{ $item['course_name'] }}</td>
            <td>{{ $item['total_students'] }}</td>
            <td>{{ $item['pass_rate'] }}%</td>
            <td>Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-secondary py-4">
                Belum ada data statistik kursus.
            </td>
        </tr>
    @endforelse

</tbody>

        </table>
    </div>

</div>

@endsection
