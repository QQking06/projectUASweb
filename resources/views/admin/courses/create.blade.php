@extends('layouts.admin')
@section('title', 'Tambah Kursus')

@section('content')

<h3 class="mb-4" style="color:#1E1E1E;">Tambah Kursus Baru</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.courses.store') }}" method="POST" 
      class="bg-white p-4 rounded-3 border" style="max-width:600px;">
    @csrf

    {{-- NAMA KURSUS --}}
    <div class="mb-3">
        <label class="form-label">Nama Kursus</label>
        <input type="text" name="name" class="form-control">
    </div>

    {{-- DURASI --}}
    <div class="mb-3">
        <label class="form-label">Durasi</label>
        <input type="text" name="duration" class="form-control" placeholder="Contoh: 3 Bulan">
    </div>

    {{-- BIAYA --}}
    <div class="mb-3">
        <label class="form-label">Biaya</label>
        <input type="text" name="price" id="priceInput" class="form-control" placeholder="Rp 0">
    </div>

    {{-- INSTRUKTUR --}}
    <div class="mb-3">
        <label class="form-label">Instruktur</label>
        <select name="instructor_id" class="form-select">
            @foreach ($instructors as $ins)
                <option value="{{ $ins->id }}">{{ $ins->name }}</option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border-radius:12px;">Simpan</button>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary" style="border-radius:12px;">Batal</a>

</form>

{{-- JS FORMAT RUPIAH --}}
<script>
    const priceInput = document.getElementById('priceInput');

    priceInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        value = new Intl.NumberFormat('id-ID').format(value);
        e.target.value = value ? `Rp ${value}` : '';
    });
</script>

@endsection
