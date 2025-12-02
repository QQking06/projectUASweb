@extends('layouts.instructor')

@section('title', 'Jadwal Mengajar')
@section('page_title', 'Jadwal Mengajar')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-4">Jadwal Mengajar</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Kursus</th>
                        <th>Ruangan</th>
                        <th>Jumlah Siswa</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $item)
                        <tr>
                            <!-- Hari -->
                            <td>{{ $item->day }}</td>

                            <!-- Waktu -->
                            <td>
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->start_time)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->end_time)->format('H:i') }}
                            </td>

                            <!-- Nama kursus -->
                            <td>{{ $item->course->name ?? '-' }}</td>

                            <!-- Ruangan -->
                            <td>{{ $item->room ?? '-' }}</td>

                            <!-- Jumlah siswa -->
                            <td>{{ $item->studentClasses->count() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Jadwal belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
