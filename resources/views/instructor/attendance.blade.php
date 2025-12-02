@extends('layouts.instructor')

@section('title', 'Absensi Kelas')
@section('page_title', 'Absensi Kelas')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-4">Absensi Kelas</h5>

        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- PILIH KELAS --}}
        <form method="GET" action="{{ route('instructor.attendance') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->day }} - {{ $class->course->name }} ({{ $class->room }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </div>
        </form>

        {{-- JIKA BELUM PILIH KELAS --}}
        @if(!request('class_id'))
            <p class="text-muted">Silakan pilih kelas untuk mengisi absensi.</p>
            @return
        @endif

        {{-- TABLE SISWA --}}
        <form method="POST" action="{{ route('instructor.attendance.store') }}">
            @csrf

            <input type="hidden" name="class_id" value="{{ request('class_id') }}">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($students as $s)
                    <tr>
                        <td>{{ $s->name }}</td>

                        <td>
                            <select class="form-select" name="status[{{ $s->id }}]">
                                <option value="hadir">Hadir</option>
                                <option value="izin">Izin</option>
                                <option value="alpha">Alpha</option>
                            </select>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <button class="btn btn-primary mt-3">Simpan Absensi</button>

        </form>

    </div>
</div>

@endsection
