@extends('layouts.instructor')

@section('title', 'Daftar Siswa')
@section('page_title', 'Daftar Siswa')

@section('content')


{{-- ===================== --}}
{{-- SWEETALERT TOAST      --}}
{{-- ===================== --}}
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



<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Daftar Siswa</h5>

            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalAddStudent">
                + Tambah Siswa
            </button>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($students as $item)

                    @php
                        $studentClass = $item->studentClasses->first();
                        $class = $studentClass?->class;
                        $courseName = $class?->course?->name;
                    @endphp

                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $courseName ?? '-' }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ ucfirst($item->status) }}</td>

                        <td class="text-center">

                            {{-- BUTTON EDIT --}}
                            <button class="btn btn-sm"
                                style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditStudent-{{ $item->id }}">
                                Edit
                            </button>

                            {{-- BUTTON DELETE --}}
                            <button class="btn btn-sm btnDelete"
                                    data-id="{{ $item->id }}"
                                    style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                                Hapus
                            </button>

                            {{-- FORM DELETE --}}
                            <form id="deleteForm-{{ $item->id }}"
                                  action="{{ route('instructor.students.destroy', $item->id) }}"
                                  method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>
                    </tr>


                    {{-- ========================== --}}
                    {{-- MODAL EDIT                 --}}
                    {{-- ========================== --}}
                    <div class="modal fade" id="modalEditStudent-{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 rounded-3">

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Siswa</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('instructor.students.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control"
                                                   value="{{ $item->name }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control"
                                                   value="{{ $item->email }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Nomor Telepon</label>
                                            <input type="text" name="phone" class="form-control"
                                                   value="{{ $item->phone }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Kelas</label>
                                            <select name="class_id" class="form-select" required>
                                                @foreach($classOptions as $c)
                                                    <option value="{{ $c->id }}"
                                                        {{ $studentClass?->class_id == $c->id ? 'selected' : '' }}>
                                                        {{ $c->day }} - {{ $c->course->name }} ({{ $c->room }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select" required>
                                                <option value="Aktif"    {{ $item->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Nonaktif" {{ $item->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada siswa.</td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>



{{-- ========================== --}}
{{-- MODAL TAMBAH SISWA        --}}
{{-- ========================== --}}
<div class="modal fade" id="modalAddStudent" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Siswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('instructor.students.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Pilih Kelas</option>
                            @foreach($classOptions as $class)
                                <option value="{{ $class->id }}">
                                    {{ $class->day }} - {{ $class->course->name }} ({{ $class->room }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">+ Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>



{{-- ========================== --}}
{{-- SWEETALERT DELETE BUTTON   --}}
{{-- ========================== --}}
<script>
document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {

        const id = this.dataset.id;

        Swal.fire({
            title: 'Hapus siswa ini?',
            text: "Siswa akan dikeluarkan dari kelas.",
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

{{-- ============================== --}}
{{-- SWEETALERT TOAST UNTUK ADD/EDIT --}}
{{-- ============================== --}}
@if(session('success'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 1700,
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

@endsection
