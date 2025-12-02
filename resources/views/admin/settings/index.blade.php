@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem')

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">

        <h5 class="fw-semibold mb-4 text-dark">Informasi Sekolah</h5>

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            <!-- SCHOOL NAME -->
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Sekolah</label>
                <input type="text" class="form-control rounded-3" name="school_name"
                       value="{{ old('school_name', $setting->school_name) }}" required>
            </div>

            <!-- ALAMAT -->
            <div class="mb-3">
                <label class="form-label fw-medium">Alamat Sekolah</label>
                <textarea class="form-control rounded-3" name="school_address" rows="3">{{ old('school_address', $setting->school_address) }}</textarea>
            </div>

            <!-- TELEPON -->
            <div class="mb-4">
                <label class="form-label fw-medium">Nomor Telepon</label>
                <input type="text" class="form-control rounded-3" name="school_phone"
                       value="{{ old('school_phone', $setting->school_phone) }}">
            </div>

            <hr class="my-4">

            <h5 class="fw-semibold mb-3 text-dark">Pengaturan Akun Admin</h5>

            <!-- ADMIN NAME -->
            <div class="mb-3">
                <label class="form-label fw-medium">Nama Admin</label>
                <input type="text" class="form-control rounded-3" name="name"
                       value="{{ old('name', $admin->name) }}" required>
            </div>

            <!-- ADMIN EMAIL -->
            <div class="mb-3">
                <label class="form-label fw-medium">Email Admin</label>
                <input type="email" class="form-control rounded-3" name="email"
                       value="{{ old('email', $admin->email) }}" required>
            </div>

            <!-- PASSWORD OPTIONAL -->
            <div class="mb-4">
                <label class="form-label fw-medium">Password Baru (Opsional)</label>
                <input type="password" class="form-control rounded-3" name="password" placeholder="Isi jika ingin mengubah password">
            </div>

            <!-- SUBMIT -->
            <div class="d-flex justify-content-end">
                <button class="btn px-4 py-2 text-white rounded-3"
                        style="background:#4B6BFB; border-radius:10px;">
                    Simpan Pengaturan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
