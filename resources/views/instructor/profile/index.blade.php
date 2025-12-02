@extends('layouts.instructor')

@section('title', 'Profil Instruktur')
@section('page_title', 'Profil Instruktur')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-4">Data Profil</h5>

        <div class="row g-4">

            {{-- Nama --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-white">
                    <p class="text-muted mb-1">Nama Lengkap</p>
                    <p class="fw-semibold">{{ $user->name }}</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-white">
                    <p class="text-muted mb-1">Email</p>
                    <p class="fw-semibold">{{ $user->email }}</p>
                </div>
            </div>

            {{-- Spesialisasi --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-white">
                    <p class="text-muted mb-1">Spesialisasi</p>
                    <p class="fw-semibold">{{ $user->spesialisasi ?? '-' }}</p>
                </div>
            </div>

            {{-- Pengalaman --}}
            <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-white">
                    <p class="text-muted mb-1">Pengalaman</p>
                    <p class="fw-semibold">{{ $user->pengalaman ?? '-' }}</p>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection
