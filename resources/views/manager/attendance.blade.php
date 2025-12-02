@extends('layouts.manager')

@section('title', 'Laporan Kehadiran')
@section('page_title', 'Laporan Kehadiran')

@section('content')

<style>
    .card-soft {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 22px;
        transition: .2s;
    }
    .card-soft:hover { background:#fafafa; }

    .filter-label {
        font-size: .9rem;
        color: #6B7280;
        margin-bottom: .25rem;
        display: block;
    }

    .table-stat th {
        background: #f3f4f6;
        font-weight: 600;
        color: #374151;
    }
</style>

{{-- =======================
     HEADER + EXPORT BUTTON
========================== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-semibold">Laporan Kehadiran</h4>

    <div class="d-flex gap-2">

        {{-- EXPORT PDF --}}
        <form action="{{ route('manager.attendance.export.pdf') }}" method="GET">
            @csrf
            <button type="submit" class="btn text-white px-3"
                style="background:#4B6BFB; border-radius:10px;">
                Ekspor PDF
            </button>
        </form>

        {{-- EXPORT EXCEL --}}
        <form action="{{ route('manager.attendance.export.excel') }}" method="GET">
            @csrf
            <button type="submit" class="btn btn-light px-3"
                style="border-radius:10px; border:1px solid #d1d5db;">
                Ekspor Excel
            </button>
        </form>

    </div>
</div>

{{-- =======================
         FILTERS
========================== --}}
<div class="card-soft mb-4">

    <h6 class="fw-semibold mb-3">Filter Kehadiran</h6>

    <form method="GET" action="{{ route('manager.attendance') }}">
        <div class="row g-3">

            {{-- FILTER BULAN --}}
            <div class="col-md-6">
                <label class="filter-label">Filter Bulan</label>
                <select name="month" class="form-select rounded-3">
                    @forelse($months as $m)
                        <option value="{{ $m['value'] }}"
                            {{ ($selectedMonth ?? '') === $m['value'] ? 'selected' : '' }}>
                            {{ $m['label'] }}
                        </option>
                    @empty
                        <option value="">Belum ada data absensi</option>
                    @endforelse
                </select>
            </div>

            {{-- FILTER KURSUS --}}
            <div class="col-md-6">
                <label class="filter-label">Filter Kursus</label>
                <select name="course_id" class="form-select rounded-3">
                    <option value="">Semua Kursus</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ ($selectedCourseId ?? '') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary px-4"
                style="background:#4B6BFB;border:none;border-radius:10px;">
                Terapkan Filter
            </button>
        </div>
    </form>

</div>


{{-- =======================
         TABEL KEHADIRAN
========================== --}}
<div class="card-soft">

    <h6 class="fw-semibold mb-3">Data Kehadiran Siswa</h6>

    <div class="table-responsive">

        <table class="table table-bordered table-stat align-middle">
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Total Pertemuan</th>
                    <th>Hadir</th>
                    <th>Tidak Hadir</th>
                    <th>Persentase</th>
                </tr>
            </thead>

            <tbody>
    @forelse($reports as $row)
        <tr>
            <td>{{ $row['class_name'] }}</td>
            <td>{{ $row['total_meetings'] }}</td>
            <td>{{ $row['hadir'] }}</td>
            <td>{{ $row['tidak_hadir'] }}</td>
            <td>{{ $row['percentage'] }}%</td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-secondary py-4">
                Belum ada data kehadiran untuk filter yang dipilih.
            </td>
        </tr>
    @endforelse
</tbody>


        </table>

    </div>

</div>

@endsection
