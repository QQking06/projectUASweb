@extends('layouts.admin')
@section('title','Data Pembayaran')

@section('content')

@php
    // Fallback jika controller belum mengirim variabel ini
    use App\Models\User;
    use App\Models\ClassModel;

    $students = $students ?? User::where('role', 'Siswa')->orderBy('name')->get();
    $classes  = $classes  ?? ClassModel::with('course')->orderBy('day')->get();

    // Sesuaikan dengan yang kamu pakai di controller (create/edit)
    $methods  = $methods  ?? ['Transfer', 'Cash'];
    $statuses = $statuses ?? ['Pending', 'Lunas'];
@endphp

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 style="color:#1E1E1E;">Data Pembayaran</h3>

    {{-- TOMBOL MODAL TAMBAH --}}
    <button class="btn btn-primary"
        style="background:#4B6BFB; border-radius:12px;"
        data-bs-toggle="modal" data-bs-target="#modalAddPayment">
        + Tambah Pembayaran
    </button>
</div>

{{-- TABEL --}}
<div class="bg-white rounded-3 border" style="border-color:#E5E7EB;">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead style="background:#F9FAFB; border-bottom:1px solid #E5E7EB;">
                <tr>
                    <th class="px-4 py-3">Siswa</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($payments as $p)
                <tr style="border-bottom:1px solid #E5E7EB;">

                    {{-- SISWA --}}
                    <td class="px-4 py-3">{{ $p->student->name ?? '-' }}</td>

                    {{-- KELAS --}}
                    <td class="px-4 py-3">
                        @php
                            $cls = $p->class;
                            $label = $cls && $cls->course
                                ? $cls->course->name.' — '.$cls->day.' ('.
                                    \Carbon\Carbon::createFromFormat('H:i:s',$cls->start_time)->format('H:i').
                                    '–'.
                                    \Carbon\Carbon::createFromFormat('H:i:s',$cls->end_time)->format('H:i').
                                  ')'
                                : '-';
                        @endphp
                        {{ $label }}
                    </td>

                    {{-- JUMLAH --}}
                    <td class="px-4 py-3">Rp {{ number_format($p->amount,0,',','.') }}</td>

                    {{-- METODE --}}
                    <td class="px-4 py-3">{{ $p->method }}</td>

                    {{-- STATUS --}}
                    <td class="px-4 py-3">{{ $p->status }}</td>

                    <td class="text-center">
                        {{-- EDIT --}}
                        <button class="btn btn-sm"
                            style="color:#4B6BFB; background:#EEF2FF; border-radius:8px;"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditPayment-{{ $p->id }}">
                            Edit
                        </button>

                        {{-- DELETE --}}
                        <button class="btn btn-sm btnDelete"
                            data-id="{{ $p->id }}"
                            style="color:#DC2626; background:#FEE2E2; border-radius:8px;">
                            Hapus
                        </button>

                        <form id="deleteForm-{{ $p->id }}"
                            action="{{ route('admin.payments.destroy', $p->id) }}"
                            method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>


                {{-- =============================== --}}
                {{--           MODAL EDIT            --}}
                {{-- =============================== --}}
                <div class="modal fade" id="modalEditPayment-{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-3">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form action="{{ route('admin.payments.update',$p->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-body">

                                    {{-- SISWA --}}
                                    <div class="mb-3">
                                        <label class="form-label">Siswa</label>
                                        <select name="student_id" class="form-select" required>
                                            @foreach($students as $s)
                                                <option value="{{ $s->id }}"
                                                    {{ $p->student_id == $s->id ? 'selected' : '' }}>
                                                    {{ $s->name }} ({{ $s->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- KELAS --}}
                                    <div class="mb-3">
                                        <label class="form-label">Kelas</label>
                                        <select name="class_id" class="form-select" required>
                                            @foreach($classes as $c)
                                                <option value="{{ $c->id }}"
                                                    {{ $p->class_id == $c->id ? 'selected' : '' }}>
                                                    {{ $c->course->name ?? '-' }} — {{ $c->day }}
                                                    ({{ \Carbon\Carbon::createFromFormat('H:i:s',$c->start_time)->format('H:i') }}–
                                                     {{ \Carbon\Carbon::createFromFormat('H:i:s',$c->end_time)->format('H:i') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- JUMLAH --}}
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah</label>
                                        <input type="text" name="amount"
                                            class="form-control price-format"
                                            value="Rp {{ number_format($p->amount,0,',','.') }}"
                                            required>
                                    </div>

                                    {{-- METODE --}}
                                    <div class="mb-3">
                                        <label class="form-label">Metode</label>
                                        <select name="method" class="form-select" required>
                                            @foreach($methods as $m)
                                                <option value="{{ $m }}" {{ $p->method == $m ? 'selected' : '' }}>
                                                    {{ $m }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- STATUS --}}
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            @foreach($statuses as $s)
                                                <option value="{{ $s }}" {{ $p->status == $s ? 'selected' : '' }}>
                                                    {{ $s }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- CATATAN --}}
                                    <div class="mb-3">
                                        <label class="form-label">Catatan</label>
                                        <textarea name="notes" class="form-control" rows="3">{{ $p->notes }}</textarea>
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



{{-- =============================== --}}
{{--          MODAL TAMBAH          --}}
{{-- =============================== --}}
<div class="modal fade" id="modalAddPayment" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-3">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.payments.store') }}" method="POST">
                @csrf

                <div class="modal-body">

                    {{-- SISWA --}}
                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Pilih siswa</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- KELAS --}}
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Pilih kelas</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}">
                                    {{ $c->course->name ?? '-' }} — {{ $c->day }}
                                    ({{ \Carbon\Carbon::createFromFormat('H:i:s',$c->start_time)->format('H:i') }}–
                                     {{ \Carbon\Carbon::createFromFormat('H:i:s',$c->end_time)->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- JUMLAH --}}
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="text" name="amount" class="form-control price-format" placeholder="Rp 0" required>
                    </div>

                    {{-- METODE --}}
                    <div class="mb-3">
                        <label class="form-label">Metode</label>
                        <select name="method" class="form-select" required>
                            @foreach($methods as $m)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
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



{{-- =============================== --}}
{{--      SWEETALERT CDN             --}}
{{-- =============================== --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- =============================== --}}
{{--      FORMAT RUPIAH INPUT        --}}
{{-- =============================== --}}
<script>
document.addEventListener('input', function(e){
    if(e.target.classList.contains('price-format')){
        let v = e.target.value.replace(/[^0-9]/g,'');
        v = new Intl.NumberFormat('id-ID').format(v);
        e.target.value = v ? `Rp ${v}` : '';
    }
});
</script>

{{-- =============================== --}}
{{--     SWEETALERT DELETE BUTTON    --}}
{{-- =============================== --}}
<script>
document.querySelectorAll('.btnDelete').forEach(btn=>{
    btn.addEventListener('click',function(){
        const id = this.dataset.id;

        Swal.fire({
            title: 'Hapus data?',
            text: "Data pembayaran akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, hapus!'
        }).then((result)=>{
            if(result.isConfirmed){
                document.getElementById(`deleteForm-${id}`).submit();
            }
        });
    });
});
</script>

{{-- =============================== --}}
{{--      SWEETALERT TOAST SUCCESS   --}}
{{-- =============================== --}}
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
