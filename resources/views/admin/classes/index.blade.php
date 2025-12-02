@extends('layouts.admin')
@section('title','Jadwal Kelas')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 style="color:#1E1E1E;">Jadwal Kelas</h3>

    {{-- TOMBOL MODAL TAMBAH --}}
    <button class="btn btn-primary"
        style="background:#4B6BFB; border-radius:12px;"
        data-bs-toggle="modal" data-bs-target="#modalAddClass">
        + Tambah Jadwal
    </button>
</div>

{{-- TABEL --}}
<div class="bg-white rounded-3 border" style="border-color:#E5E7EB;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                <tr>
                    <th class="px-4 py-3">Hari</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Kursus</th>
                    <th class="px-4 py-3">Ruangan</th>
                    <th class="px-4 py-3">Instruktur</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>

                @foreach($classes as $c)
                <tr style="border-bottom:1px solid #E5E7EB;">
                    <td class="px-4 py-3">{{ $c->day }}</td>
                    <td class="px-4 py-3">
                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $c->start_time)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::createFromFormat('H:i:s', $c->end_time)->format('H:i') }}
                    </td>
                    <td class="px-4 py-3">{{ $c->course->name ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $c->room ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $c->instructor->name ?? '-' }}</td>

                    <td class="text-center">

                        {{-- BUTTON EDIT --}}
                        <button class="btn btn-sm"
                            style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditClass-{{ $c->id }}">
                            Edit
                        </button>

                        {{-- DELETE BUTTON --}}
                        <button class="btn btn-sm btnDelete"
                            data-id="{{ $c->id }}"
                            style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                            Hapus
                        </button>

                        {{-- FORM DELETE --}}
                        <form id="deleteForm-{{ $c->id }}"
                              action="{{ route('admin.classes.destroy', $c->id) }}"
                              method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                    </td>
                </tr>

                {{-- =================================== --}}
                {{--              MODAL EDIT            --}}
                {{-- =================================== --}}
                <div class="modal fade" id="modalEditClass-{{ $c->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-3">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Jadwal Kelas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('admin.classes.update', $c->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">

                                    {{-- Kursus --}}
                                    <div class="mb-3">
                                        <label class="form-label">Kursus</label>
                                        <select name="course_id" class="form-select" required>
                                            @foreach(\App\Models\Course::orderBy('name')->get() as $course)
                                                <option value="{{ $course->id }}"
                                                    {{ $c->course_id == $course->id ? 'selected' : '' }}>
                                                    {{ $course->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Instruktur --}}
                                    <div class="mb-3">
                                        <label class="form-label">Instruktur</label>
                                        <select name="instructor_id" class="form-select" required>
                                            @foreach(\App\Models\User::where('role','Instruktur')->orderBy('name')->get() as $ins)
                                                <option value="{{ $ins->id }}"
                                                    {{ $c->instructor_id == $ins->id ? 'selected' : '' }}>
                                                    {{ $ins->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Hari</label>
                                            <select name="day" class="form-select" required>
                                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $d)
                                                    <option value="{{ $d }}"
                                                        {{ $c->day == $d ? 'selected' : '' }}>
                                                        {{ $d }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Mulai</label>
                                            <input type="time" name="start_time"
                                                value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $c->start_time)->format('H:i') }}"
                                                class="form-control" required>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Selesai</label>
                                            <input type="time" name="end_time"
                                                value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $c->end_time)->format('H:i') }}"
                                                class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Ruangan</label>
                                        <input type="text" name="room"
                                            class="form-control" value="{{ $c->room }}">
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button class="btn btn-primary">Update</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>
</div>



{{-- =================================== --}}
{{--            MODAL TAMBAH            --}}
{{-- =================================== --}}
<div class="modal fade" id="modalAddClass" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Jadwal Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.classes.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    {{-- Kursus --}}
                    <div class="mb-3">
                        <label class="form-label">Kursus</label>
                        <select name="course_id" class="form-select" required>
                            <option value="">-- Pilih Kursus --</option>
                            @foreach(\App\Models\Course::orderBy('name')->get() as $course)
                                <option value="{{ $course->id }}">{{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Instruktur --}}
                    <div class="mb-3">
                        <label class="form-label">Instruktur</label>
                        <select name="instructor_id" class="form-select" required>
                            <option value="">-- Pilih Instruktur --</option>
                            @foreach(\App\Models\User::where('role','Instruktur')->orderBy('name')->get() as $ins)
                                <option value="{{ $ins->id }}">{{ $ins->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Hari --}}
                    <div class="mb-3">
                        <label class="form-label">Hari</label>
                        <select name="day" class="form-select" required>
                            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Waktu --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mulai</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Selesai</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>

                    {{-- Ruangan --}}
                    <div class="mb-3">
                        <label class="form-label">Ruangan</label>
                        <input type="text" name="room" class="form-control" placeholder="Contoh: Ruang A">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>



{{-- =================================== --}}
{{--         SWEETALERT CDN             --}}
{{-- =================================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- =================================== --}}
{{--         SWEETALERT DELETE          --}}
{{-- =================================== --}}
<script>
document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data jadwal ini akan dihapus permanen.",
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

{{-- =================================== --}}
{{--        SWEETALERT SUCCESS TOAST    --}}
{{-- =================================== --}}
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

@endsection
