@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')

<h3 class="mb-4" style="color:#1E1E1E;">Edit Pengguna</h3>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white p-4 rounded-3 border"
      style="border-color:#E5E7EB; max-width:600px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password (opsional)</label>
        <input type="password" name="password" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Peran</label>
        <select name="role" class="form-select" required>
            @foreach($roles as $r)
                <option value="{{ $r }}" {{ $user->role == $r ? 'selected' : '' }}>
                    {{ $r }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="Aktif" {{ $user->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ $user->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border:none; border-radius:12px;">
        Update
    </button>

    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="border-radius:12px;">
        Batal
    </a>

</form>

@endsection
