@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')

<h3 class="mb-4" style="color:#1E1E1E;">Tambah Pengguna Baru</h3>

<form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-4 rounded-3 border"
      style="border-color:#E5E7EB; max-width:600px;">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Peran</label>
        <select name="role" class="form-select" required>
            @foreach($roles as $r)
                <option value="{{ $r }}">{{ $r }}</option>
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

    <button class="btn btn-primary" style="background:#4B6BFB; border:none; border-radius:12px;">
        Simpan
    </button>

    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="border-radius:12px;">
        Batal
    </a>

</form>

@endsection
