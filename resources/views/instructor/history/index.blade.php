@extends('layouts.instructor')

@section('title', 'Riwayat Mengajar')
@section('page_title', 'Riwayat Mengajar')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <h5 class="fw-semibold mb-4">Daftar Kelas yang Anda Ajar</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kursus</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Jumlah Siswa</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td>{{ $class->course->name }}</td>
                            <td>{{ $class->day }}</td>
                            <td>
    {{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }}
    -
    {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }}
</td>

                            <td>{{ $class->room }}</td>
                            <td>{{ $class->studentClasses->count() }} siswa</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada kelas yang Anda ajar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
