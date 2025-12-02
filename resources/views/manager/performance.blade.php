@extends('layouts.manager')

@section('title', 'Kinerja Instruktur')
@section('page_title', 'Kinerja Instruktur')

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
    <h4 class="fw-semibold">Kinerja Instruktur</h4>

    <div class="d-flex gap-2">

        {{-- EKSPOR PDF --}}
        <form action="{{ route('manager.performance.export.pdf') }}" method="GET">
            @csrf
            <button type="submit" class="btn text-white px-3"
                    style="background:#4B6BFB; border-radius:10px;">
                Ekspor PDF
            </button>
        </form>

        {{-- EKSPOR EXCEL --}}
        <form action="{{ route('manager.performance.export.excel') }}" method="GET">
            @csrf
            <button type="submit" class="btn btn-light px-3"
                    style="border-radius:10px; border:1px solid #d1d5db;">
                Ekspor Excel
            </button>
        </form>

    </div>
</div>

{{-- =======================
        TABEL KINERJA
========================== --}}
<div class="card-soft">

    <h6 class="fw-semibold mb-3">Data Kinerja Instruktur</h6>

    <div class="table-responsive">
        <table class="table table-bordered table-stat align-middle">
            <thead>
                <tr>
                    <th>Nama Instruktur</th>
                    <th>Kursus</th>
                    <th>Jumlah Siswa</th>
                    <th>Nilai Rata-rata</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
@forelse ($data as $row)
    <tr>
        <td>{{ $row['name'] }}</td>
        <td>{{ $row['course'] }}</td>
        <td>{{ $row['students'] }}</td>
        <td>{{ $row['average_score'] ?? '-' }}</td>
        <td>{{ $row['rating'] ?? '-' }}</td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center text-secondary py-4">
            Belum ada data kinerja instruktur.
        </td>
    </tr>
@endforelse
</tbody>

        </table>
    </div>

</div>

@endsection
