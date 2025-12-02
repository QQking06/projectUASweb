@extends('layouts.admin')

@section('title', 'Data Pengguna')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 style="color:#1E1E1E;">Data Pengguna</h3>

    {{-- TOMBOL MODAL TAMBAH --}}
    <button class="btn btn-primary"
        style="background:#4B6BFB; border:none; border-radius:12px;"
        data-bs-toggle="modal" data-bs-target="#modalAddUser">
        + Tambah Pengguna
    </button>
</div>

{{-- ALERT ERROR (VALIDASI) --}}
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- ============================== --}}
{{--            TABLE               --}}
{{-- ============================== --}}
<div class="bg-white rounded-3 border p-0" style="border-color:#E5E7EB;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                    <tr style="border-bottom:1px solid #E5E7EB;">
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->role }}</td>
                        <td class="px-4 py-3">{{ $user->status }}</td>

                        <td class="text-center">

                            {{-- TOMBOL EDIT (MODAL) --}}
                            <button class="btn btn-sm"
                                style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditUser-{{ $user->id }}">
                                Edit
                            </button>

                            {{-- TOMBOL HAPUS (SWEETALERT) --}}
                            <button type="button"
                                class="btn btn-sm btn-delete-user"
                                data-id="{{ $user->id }}"
                                style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                                Hapus
                            </button>

                            {{-- FORM DELETE HIDDEN --}}
                            <form id="deleteUserForm-{{ $user->id }}"
                                  action="{{ route('admin.users.destroy', $user->id) }}"
                                  method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>

                        </td>
                    </tr>


                    {{-- ============================== --}}
                    {{--         MODAL EDIT USER        --}}
                    {{-- ============================== --}}
                    <div class="modal fade" id="modalEditUser-{{ $user->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 rounded-3">

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Pengguna</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">

                                        {{-- Nama --}}
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="name" class="form-control"
                                                   value="{{ $user->name }}" required>
                                        </div>

                                        {{-- Email --}}
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                   value="{{ $user->email }}" required>
                                        </div>

                                        {{-- Password --}}
                                        <div class="mb-3">
                                            <label class="form-label">Password (opsional)</label>
                                            <input type="password" name="password" class="form-control">
                                            <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                                        </div>

                                        {{-- Peran --}}
                                        <div class="mb-3">
                                            <label class="form-label">Peran</label>
                                            <select name="role" class="form-select" required>
                                                @foreach($roles as $r)
                                                    <option value="{{ $r }}"
                                                        {{ $user->role == $r ? 'selected' : '' }}>
                                                        {{ $r }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Status --}}
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select" required>
                                                <option value="Aktif"     {{ $user->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Nonaktif"  {{ $user->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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


{{-- ============================== --}}
{{--      MODAL TAMBAH USER        --}}
{{-- ============================== --}}
<div class="modal fade" id="modalAddUser" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    {{-- Peran --}}
                    <div class="mb-3">
                        <label class="form-label">Peran</label>
                        <select name="role" class="form-select" required>
                            @foreach($roles as $r)
                                <option value="{{ $r }}">{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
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
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- ============================== --}}
{{--      SWEETALERT SCRIPTS       --}}
{{-- ============================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DELETE CONFIRMATION
    document.querySelectorAll('.btn-delete-user').forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.getAttribute('data-id');

            Swal.fire({
                title: 'Hapus Pengguna?',
                text: "Pengguna ini akan dihapus dari sistem.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteUserForm-' + id).submit();
                }
            });
        });
    });

});
</script>

{{-- TOAST SUCCESS --}}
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
