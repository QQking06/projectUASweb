@extends('layouts.admin')
@section('title','Edit Jadwal Kelas')

@section('content')
<h3 class="mb-4" style="color:#1E1E1E;">Edit Jadwal Kelas</h3>

<form action="{{ route('admin.classes.update', $class->id) }}" method="POST" class="bg-white p-4 rounded-3 border" style="max-width:700px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Kursus</label>
        <select name="course_id" class="form-select" required>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ $class->course_id == $course->id ? 'selected' : '' }}>{{ $course->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Instruktur</label>
        <select name="instructor_id" class="form-select" required>
            @foreach($instructors as $ins)
                <option value="{{ $ins->id }}" {{ $class->instructor_id == $ins->id ? 'selected' : '' }}>{{ $ins->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Hari</label>
            <select name="day" class="form-select" required>
                @foreach($days as $d)
                    <option value="{{ $d }}" {{ $class->day == $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">Waktu Mulai</label>
            <input type="time" name="start_time" value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $class->start_time)->format('H:i') }}" class="form-control" required>
        </div>

        <div class="col-md-3 mb-3">
            <label class="form-label">Waktu Selesai</label>
            <input type="time" name="end_time" value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $class->end_time)->format('H:i') }}" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ruangan</label>
        <input type="text" name="room" value="{{ $class->room }}" class="form-control">
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border-radius:12px;">Update</button>
    <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary" style="border-radius:12px;">Batal</a>
</form>
@endsection
