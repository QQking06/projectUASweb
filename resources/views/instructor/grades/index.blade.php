@extends('layouts.instructor')

@section('title', 'Penilaian & Catatan')
@section('page_title', 'Penilaian & Catatan')

@section('content')

{{-- ================================================= --}}
{{-- SWEETALERT TOAST SUKSES / ERROR (ADD / EDIT)      --}}
{{-- ================================================= --}}
@if(session('success'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 1800,
    timerProgressBar: true,
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: "{{ session('error') }}",
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
});
</script>
@endif


<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-semibold">Penilaian & Catatan</h5>

            <button class="btn btn-primary rounded-3"
                style="background:#4B6BFB;border:none;"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahNilai">
                + Tambah Nilai
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Minggu</th>
                        <th>Nilai</th>
                        <th>Feedback</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($grades as $grade)
                    <tr>
                        <td>{{ $grade->student->name }}</td>
                        <td>Minggu {{ $grade->week }}</td>
                        <td>{{ $grade->score }}</td>
                        <td>{{ $grade->feedback ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($grade->date)) }}</td>

                        <td class="text-center">

                            {{-- BUTTON EDIT --}}
                            <button class="btn btn-sm"
                                style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditGrade-{{ $grade->id }}">
                                Edit
                            </button>

                            {{-- BUTTON HAPUS --}}
                            <button class="btn btn-sm btnDelete"
                                data-id="{{ $grade->id }}"
                                style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                                Hapus
                            </button>

                            {{-- FORM DELETE --}}
                            <form id="deleteForm-{{ $grade->id }}"
                                  action="{{ route('instructor.grades.destroy', $grade->id) }}"
                                  method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>
                    </tr>

                    {{-- ========================= --}}
                    {{-- MODAL EDIT NILAI          --}}
                    {{-- ========================= --}}
                    <div class="modal fade" id="modalEditGrade-{{ $grade->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content rounded-4 border-0">

                                <div class="modal-header">
                                    <h5 class="modal-title fw-semibold">Edit Nilai</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form method="POST"
                                    action="{{ route('instructor.grades.update', $grade->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label">Minggu</label>
                                            <input type="number" name="week" class="form-control"
                                                   value="{{ $grade->week }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Nilai</label>
                                            <input type="number" name="score" class="form-control"
                                                   value="{{ $grade->score }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Feedback</label>
                                            <textarea name="feedback" class="form-control"
                                                      rows="3">{{ $grade->feedback }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tanggal</label>
                                            <input type="date" name="date" class="form-control"
                                                   value="{{ $grade->date }}" required>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary"
                                                style="background:#4B6BFB;border:none;">
                                            Simpan Perubahan
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada penilaian.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


{{-- ========================= --}}
{{-- MODAL TAMBAH NILAI       --}}
{{-- ========================= --}}
<div class="modal fade" id="modalTambahNilai" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">
                <h5 class="modal-title fw-semibold">
                    Tambah Nilai Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @include('instructor.grades.create-form')
            </div>

        </div>
    </div>
</div>


{{-- ================================================= --}}
{{-- SWEETALERT DELETE BUTTON                         --}}
{{-- ================================================= --}}
<script>
document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;

        Swal.fire({
            title: 'Hapus nilai ini?',
            text: "Data nilai akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`deleteForm-${id}`).submit();
            }
        });
    });
});
</script>


@endsection
