@extends('layouts.manager')

@section('title', 'Dashboard Manajer')
@section('page_title', 'Dashboard Manajer')

@section('content')

<style>
    .card-soft {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 22px;
        transition: .2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-soft:hover { background: #fafafa; }

    .icon-badge {
    width: 48px;
    height: 48px;
    background: #EEF2FF;      /* warna ungu muda */
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-badge img {
    width: 26px;
    height: 26px;
    filter: invert(33%) sepia(61%) saturate(2668%) hue-rotate(222deg) brightness(95%) contrast(95%);
    /* ini membuat warna icon menjadi biru (#4B6BFB) meskipun SVG hitam */
}


</style>

<div class="mb-4">
    <h4 class="fw-semibold">Ringkasan Manajemen</h4>
</div>

<div class="row g-3">

    {{-- ===== TOTAL PENDAPATAN ===== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="text-secondary small mb-1">Total Pendapatan</div>
                <div class="fw-semibold fs-5">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
            </div>

            <div class="icon-badge">
    <img src="/icons/finance.svg" alt="">
</div>


        </div>
    </div>

    {{-- ===== SISWA AKTIF ===== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="text-secondary small mb-1">Siswa Aktif</div>
                <div class="fw-semibold fs-5">
                    {{ $totalSiswa }}
                </div>
            </div>

            <div class="icon-badge">
    <img src="/icons/performance.svg" alt="">
</div>

        </div>
    </div>

    {{-- ===== KURSUS TERPOPULER ===== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="text-secondary small mb-1">Kursus Terpopuler</div>

                <div class="fw-semibold fs-5">
                    @if($popularClass && $popularClass->total > 0)
                        {{ $popularClass->course->name ?? $popularClass->name }}
                    @else
                        Belum ada data
                    @endif
                </div>
            </div>

            <div class="icon-badge">
    <img src="/icons/courses.svg" alt="">
</div>

        </div>
    </div>

</div>

@endsection
