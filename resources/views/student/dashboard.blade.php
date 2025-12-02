@extends('layouts.student')

@section('title', 'Dashboard Siswa')
@section('page_title', 'Dashboard Siswa')

@section('content')

<style>
    .card-soft {
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
        transition: .2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-soft:hover { background: #fafafa; }

    .icon-badge {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #E8E4FF; /* sama seperti dashboard manajer */
    flex-shrink: 0;
}

/* SAMAKAN WARNA ICON DENGAN DASHBOARD MANAJER */
.icon-badge img {
    width: 26px;
    height: 26px;
    filter: invert(33%) sepia(55%) saturate(3000%) hue-rotate(226deg) brightness(92%) contrast(95%);
}

</style>

<div class="mb-4">
    <h4 class="fw-semibold">Ringkasan</h4>
</div>

<div class="row g-3">

    {{-- ===================== KURSUS AKTIF ===================== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="card-title-small">Kursus Aktif</div>

                @if($activeClass)
                    <div class="fw-semibold fs-6">
                        {{ $activeClass->course->name ?? $activeClass->name }}
                    </div>

                    <div class="text-secondary small">
                        {{ $activeClass->day }},
                        {{ \Carbon\Carbon::parse($activeClass->start_time)->format('H:i') }}
                        -
                        {{ \Carbon\Carbon::parse($activeClass->end_time)->format('H:i') }}
                    </div>
                @else
                    <div class="fw-semibold fs-6 text-muted">Belum ada data</div>
                @endif
            </div>

            <div class="icon-badge">
                <img src="/icons/courses.svg" alt="Kursus">
            </div>
        </div>
    </div>

    {{-- ===================== NILAI RATA-RATA ===================== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="card-title-small">Nilai Rata-rata</div>

                @if(!is_null($avgScore))
                    <div class="fw-semibold fs-6">{{ round($avgScore) }}</div>
                @else
                    <div class="fw-semibold fs-6 text-muted">Belum ada data</div>
                @endif
            </div>

            <div class="icon-badge">
                <img src="/icons/score.svg" alt="Score">
            </div>
        </div>
    </div>

    {{-- ===================== STATUS PEMBAYARAN ===================== --}}
    <div class="col-md-4">
        <div class="card-soft">
            <div>
                <div class="card-title-small">Status Pembayaran</div>

                @if($lastPayment)
                    <div class="fw-semibold fs-6 text-capitalize">
                        {{ $lastPayment->status }}
                    </div>
                    <div class="text-secondary small">
                        Jumlah: Rp {{ number_format($lastPayment->amount, 0, ',', '.') }}
                    </div>
                @else
                    <div class="fw-semibold fs-6 text-muted">Belum ada data</div>
                @endif
            </div>

            <div class="icon-badge">
                <img src="/icons/payment.svg" alt="Payment">
            </div>
        </div>
    </div>

</div>

{{-- ===================== JADWAL BERIKUTNYA ===================== --}}
<div class="mt-4">
    <div class="card-soft" style="display:block;">
        <h5 class="fw-semibold mb-2">Jadwal Berikutnya</h5>

        @if($activeClass)
            <div class="fw-semibold">
                {{ $activeClass->course->name ?? $activeClass->name }}
            </div>

            <div class="text-secondary small">
                {{ $activeClass->day }},
                {{ \Carbon\Carbon::parse($activeClass->start_time)->format('H:i') }}
                -
                {{ \Carbon\Carbon::parse($activeClass->end_time)->format('H:i') }}
            </div>

            <div class="text-secondary small">
                Ruangan: {{ $activeClass->room }}
            </div>
        @else
            <p class="text-secondary small">Belum ada data.</p>
        @endif
    </div>
</div>

@endsection
