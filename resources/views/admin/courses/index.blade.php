@extends('layouts.admin')
@section('title', 'Daftar Kursus')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 style="color:#1E1E1E;">Daftar Kursus</h3>

    {{-- TOMBOL MODAL TAMBAH --}}
    <button class="btn btn-primary"
        style="background:#4B6BFB; border-radius:12px;"
        data-bs-toggle="modal" data-bs-target="#modalAddCourse">
        + Tambah Kursus
    </button>
</div>

<div class="bg-white rounded-3 border" style="border-color:#E5E7EB;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                <tr>
                    <th class="px-4 py-3">Nama Kursus</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Biaya</th>
                    <th class="px-4 py-3">Instruktur</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($courses as $course)
                <tr style="border-bottom:1px solid #E5E7EB;">
                    <td class="px-4 py-3">{{ $course->name }}</td>
                    <td class="px-4 py-3">{{ $course->duration }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($course->price, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $course->instructor->name }}</td>

                    <td class="text-center">

                        {{-- EDIT MODAL --}}
                        <button class="btn btn-sm"
                            style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditCourse-{{ $course->id }}">
                            Edit
                        </button>

                        {{-- DELETE SWEETALERT --}}
                        <button type="button"
                            class="btn btn-sm btn-delete"
                            data-id="{{ $course->id }}"
                            style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                            Hapus
                        </button>

                        {{-- FORM DELETE --}}
                        <form id="deleteForm-{{ $course->id }}"
                              action="{{ route('admin.courses.destroy', $course->id) }}"
                              method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                    </td>
                </tr>


                {{-- ======================================= --}}
                {{--              MODAL EDIT                 --}}
                {{-- ======================================= --}}
                <div class="modal fade" id="modalEditCourse-{{ $course->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-3">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Kursus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('admin.courses.update', $course->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">

                                    <div class="mb-3">
                                        <label class="form-label">Nama Kursus</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ $course->name }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Durasi</label>
                                        <input type="text" name="duration" class="form-control"
                                               value="{{ $course->duration }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Biaya</label>
                                        <input type="text" name="price" class="form-control price-format"
                                               value="Rp {{ number_format($course->price, 0, ',', '.') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Instruktur</label>
                                        <select name="instructor_id" class="form-select">
                                            @foreach ($instructors as $ins)
                                                <option value="{{ $ins->id }}"
                                                    {{ $course->instructor_id == $ins->id ? 'selected' : '' }}>
                                                    {{ $ins->name }}
                                                </option>
                                            @endforeach
                                        </select>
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



{{-- ======================================= --}}
{{--              MODAL TAMBAH               --}}
{{-- ======================================= --}}
<div class="modal fade" id="modalAddCourse" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Kursus Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.courses.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Kursus</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durasi</label>
                        <input type="text" name="duration" class="form-control" placeholder="Contoh: 3 Bulan" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Biaya</label>
                        <input type="text" name="price" class="form-control price-format" placeholder="Rp 0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Instruktur</label>
                        <select name="instructor_id" class="form-select">
                            @foreach ($instructors as $ins)
                                <option value="{{ $ins->id }}">{{ $ins->name }}</option>
                            @endforeach
                        </select>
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



{{-- ======================================= --}}
{{--         JS FORMAT RUPIAH + SWEETALERT   --}}
{{-- ======================================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Format harga
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('price-format')) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        value = new Intl.NumberFormat('id-ID').format(value);
        e.target.value = value ? `Rp ${value}` : '';
    }
});

// Delete SweetAlert
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            Swal.fire({
                title: 'Hapus Kursus?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm-' + id).submit();
                }
            });
        });
    });
});
</script>

{{-- SweetAlert Toast --}}
@if(session('success'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    });
</script>
@endif


@endsection
