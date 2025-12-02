{{-- resources/views/student/profile-edit.blade.php --}}
@extends('layouts.student')

@section('title', 'Edit Profil')
@section('page_title', 'Edit Profil')

@section('content')

<div class="p-4 rounded-3 shadow-sm bg-white border" style="max-width: 700px;">

    <h5 class="mb-3 fw-semibold">Form Edit Profil</h5>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('student.profile.update') }}" method="POST">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input 
                type="text" 
                class="form-control" 
                name="name" 
                value="{{ old('name', $user->name) }}"
                placeholder="Masukkan nama"
                required>
        </div>

        {{-- Email (read only) --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input 
                type="email" 
                class="form-control" 
                value="{{ $user->email }}" 
                readonly>
        </div>

        {{-- Nomor Telepon --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Nomor Telepon</label>
            <input 
                type="text" 
                class="form-control" 
                name="phone"
                value="{{ old('phone', $user->phone) }}"
                placeholder="Masukkan nomor telepon">
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea 
                class="form-control" 
                name="address"
                rows="3"
                placeholder="Masukkan alamat">{{ old('address', $user->address) }}</textarea>
        </div>

        {{-- Password (opsional) --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Kata Sandi Baru (Opsional)</label>
            <input 
                type="password" 
                class="form-control" 
                name="password"
                placeholder="Masukkan password baru">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah.</small>
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('student.profile') }}" class="btn btn-light me-2">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>

    </form>

</div>

@endsection
