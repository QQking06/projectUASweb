@extends('layouts.manager')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan')

@section('content')

<style>
    .card-soft {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 22px;
        transition: .2s;
    }
    .card-soft:hover { background:#fafafa; }
</style>

<div class="card-soft">

    <h5 class="fw-semibold mb-3">Pengaturan Sekolah Musik</h5>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('manager.settings.update') }}" method="POST">
        @csrf

        {{-- Nama Sekolah --}}
        <div class="mb-3">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="school_name"
                   value="{{ $setting->school_name }}"
                   class="form-control" required>
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label">Alamat Sekolah</label>
            <textarea name="school_address" rows="3" class="form-control">{{ $setting->school_address }}</textarea>
        </div>

        {{-- No Telepon --}}
        <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="school_phone"
                   value="{{ $setting->school_phone }}"
                   class="form-control">
        </div>

        <button type="submit"
                class="btn btn-primary px-4"
                style="background:#4B6BFB; border-radius:10px;">
            Simpan Perubahan
        </button>
    </form>

</div>

@endsection
