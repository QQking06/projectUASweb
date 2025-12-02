{{-- resources/views/student/history.blade.php --}}
@extends('layouts.student')

@section('title', 'Riwayat Kursus')
@section('page_title', 'Riwayat Kursus')

@section('content')

<div class="p-4 rounded-3 shadow-sm bg-white border">

    <h5 class="mb-3">Riwayat Kursus Anda</h5>

    <!-- Tabel Riwayat Kursus -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kursus</th>
                    <th>Instruktur</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>

            <tbody>

@forelse ($history as $item)
    @php
        $class = $item->class;

        // Format periode
        $periode = $class->day . ', ' .
            \Carbon\Carbon::parse($class->start_time)->format('H:i') . ' - ' .
            \Carbon\Carbon::parse($class->end_time)->format('H:i');

        // Status kelas (misal kalau soft delete dianggap selesai)
        $status = $class->deleted_at ? 'Selesai' : 'Aktif';

        // Nilai akhir (ambil rata-rata)
        $nilaiAkhir = isset($grades[$class->id])
            ? round($grades[$class->id]->avg('score'))
            : '-';
    @endphp

    <tr>
        <td>{{ $class->course->name ?? '-' }}</td>
        <td>{{ $class->instructor->name ?? '-' }}</td>
        <td>{{ $periode }}</td>
        <td>
            <span class="badge {{ $status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                {{ $status }}
            </span>
        </td>
        <td>{{ $nilaiAkhir }}</td>
    </tr>

@empty
    <tr>
        <td colspan="5" class="text-center text-muted py-3">
            Belum ada riwayat kursus.
        </td>
    </tr>
@endforelse

</tbody>


        </table>
    </div>

</div>

@endsection
