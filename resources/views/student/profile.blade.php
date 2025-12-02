{{-- resources/views/student/profile.blade.php --}}
@extends('layouts.student')

@section('title', 'Profil Siswa')
@section('page_title', 'Profil Siswa')

@section('content')

<div class="p-4 rounded-3 shadow-sm bg-white border" style="max-width: 700px;">

    <h5 class="mb-3">Informasi Profil</h5>

    <div class="mb-3">
    <label class="form-label fw-semibold">Nama Lengkap</label>
    <p class="text-muted mb-0">{{ $user->name }}</p>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Email</label>
    <p class="text-muted mb-0">{{ $user->email }}</p>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Nomor Telepon</label>
    <p class="text-muted mb-0">{{ $user->phone ?? '-' }}</p>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Alamat</label>
    <p class="text-muted mb-0">{{ $user->address ?? '-' }}</p>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Tanggal Bergabung</label>
    <p class="text-muted mb-0">{{ $user->created_at->format('d M Y') }}</p>
</div>

    <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('student.profile.edit') }}" class="btn btn-primary">
            Edit Profil
        </a>
    </div>

</div>

@endsection
