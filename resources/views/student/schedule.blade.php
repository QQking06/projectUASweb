{{-- resources/views/student/schedule.blade.php --}}
@extends('layouts.student')

@section('title', 'Jadwal Kelas')
@section('page_title', 'Jadwal Kelas')

@section('content')

<div class="p-4 rounded-3 shadow-sm bg-white border">

    <h5 class="mb-3">Jadwal Kelas Anda</h5>

    <!-- Tabel Jadwal Kelas (kosong dulu) -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hari</th>
                    <th>Waktu</th>
                    <th>Kursus</th>
                    <th>Instruktur</th>
                    <th>Ruangan</th>
                </tr>
            </thead>
            <tbody>
    @if($classes->isEmpty())
        <tr>
            <td colspan="5" class="text-center text-muted py-3">
                Belum ada jadwal.
            </td>
        </tr>
    @else
        @foreach($classes as $class)
            <tr>
                <td>{{ $class->day }}</td>

                <td>
                    {{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }}
                    -
                    {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }}
                </td>

                <td>{{ $class->course->name ?? $class->name }}</td>

                <td>{{ $class->instructor->name ?? '-' }}</td>

                <td>{{ $class->room }}</td>
            </tr>
        @endforeach
    @endif
</tbody>
        </table>
    </div>

</div>

@endsection
