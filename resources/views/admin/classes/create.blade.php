@extends('layouts.admin')
@section('title', 'Tambah Jadwal Kelas')

@section('content')

<h3 class="mb-4" style="color:#1E1E1E;">Tambah Jadwal Kelas</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.classes.store') }}" method="POST" 
      class="bg-white p-4 rounded-3 border" style="max-width:650px;">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kursus</label>
        <select name="course_id" class="form-select" required>
            <option value="">-- Pilih Kursus --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}">{{ $course->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Instruktur</label>
        <select name="instructor_id" class="form-select" required>
            <option value="">-- Pilih Instruktur --</option>
            @foreach ($instructors as $ins)
                <option value="{{ $ins->id }}">{{ $ins->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Hari</label>
        <select name="day" class="form-select" required>
            @foreach ($days as $d)
                <option value="{{ $d }}">{{ $d }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Waktu Mulai</label>
        <input type="time" name="start_time" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Waktu Selesai</label>
        <input type="time" name="end_time" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Ruangan</label>
        <input type="text" name="room" class="form-control" placeholder="Contoh: Ruang A">
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border-radius:12px;">Simpan</button>
    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary" style="border-radius:12px;">Batal</a>

</form>

@endsection
