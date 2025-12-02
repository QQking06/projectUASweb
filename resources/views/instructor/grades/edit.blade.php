@extends('instructor.layout')

@section('title', 'Edit Nilai')
@section('page_title', 'Edit Nilai Siswa')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-4">Form Edit Nilai</h5>

        <form method="POST" action="{{ route('instructor.grades.update', $grade->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select name="student_id" class="form-select">
                    @foreach($students as $siswa)
                        <option value="{{ $siswa->id }}"
                            @if($siswa->id == $grade->student_id) selected @endif>
                            {{ $siswa->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Minggu Ke</label>
                <input type="number" name="week" class="form-control" value="{{ $grade->week }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai</label>
                <input type="number" name="score" class="form-control" value="{{ $grade->score }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Feedback</label>
                <textarea name="feedback" class="form-control" rows="3">{{ $grade->feedback }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary px-4"
                style="background:#4B6BFB;border:none;">
                Update
            </button>

            <a href="{{ route('instructor.grades') }}" class="btn btn-secondary px-4">
                Batal
            </a>

        </form>

    </div>
</div>

@endsection
