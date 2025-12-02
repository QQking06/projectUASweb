<form method="POST" action="{{ route('instructor.grades.store') }}">
    @csrf

    {{-- Pilih Siswa --}}
    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <select name="student_id" class="form-select" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($students as $siswa)
                <option value="{{ $siswa->id }}">{{ $siswa->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Minggu --}}
    <div class="mb-3">
        <label class="form-label">Minggu Ke</label>
        <input type="number" name="week" class="form-control" required>
    </div>

    {{-- Nilai --}}
    <div class="mb-3">
        <label class="form-label">Nilai (0-100)</label>
        <input type="number" name="score" class="form-control" required>
    </div>

    {{-- Feedback --}}
    <div class="mb-3">
        <label class="form-label">Catatan / Feedback</label>
        <textarea name="feedback" class="form-control" rows="3"></textarea>
    </div>

    {{-- Tanggal --}}
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary px-4"
        style="background:#4B6BFB;border:none;">
        Simpan Nilai
    </button>
</form>
