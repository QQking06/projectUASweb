@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')

<h3 class="mb-4 fw-semibold" style="color:#1E1E1E;">Ringkasan Sistem</h3>

<div class="row g-4">

    {{-- Card Component --}}
    @php
        $cards = [
            [
                'title' => 'Total Pengguna',
                'value' => $totalUsers,
                'bg'    => '#E8E9FF',
                'icon'  => '
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                        viewBox="0 0 24 24" fill="none" stroke="#4B6BFB" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                '
            ],
            [
                'title' => 'Total Instruktur',
                'value' => $totalInstruktur,
                'bg'    => '#EAE8FF',
                'icon'  => '
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                        viewBox="0 0 24 24" fill="none" stroke="#7C83FD" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                '
            ],
            [
                'title' => 'Total Kursus',
                'value' => $totalCourses,
                'bg'    => '#E8E9FF',
                'icon'  => '
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                        viewBox="0 0 24 24" fill="none" stroke="#4B6BFB" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 18V5l12-2v13"/>
                        <circle cx="6" cy="18" r="3"/>
                        <circle cx="18" cy="16" r="3"/>
                    </svg>
                '
            ],
            [
                'title' => 'Total Pembayaran',
                'value' => 'Rp ' . number_format($totalPayments, 0, ',', '.'),
                'bg'    => '#EAE8FF',
                'icon'  => '
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                        viewBox="0 0 24 24" fill="none" stroke="#7C83FD" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                '
            ],
        ];
    @endphp


    {{-- LOOP CARD --}}
    @foreach($cards as $c)
        <div class="col-md-3 col-sm-6">
            <div class="p-4 rounded-4 border bg-white shadow-sm"
                 style="border-color:#E5E7EB; height:140px;">

                <p class="text-muted mb-1 small">{{ $c['title'] }}</p>

                <div class="d-flex justify-content-between align-items-end"
                     style="margin-top: 8px;">

                    <h4 class="fw-semibold" style="color:#1E1E1E;">{{ $c['value'] }}</h4>

                    <div class="rounded-4 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px; background:{{ $c['bg'] }};">
                        {!! $c['icon'] !!}
                    </div>

                </div>
            </div>
        </div>
    @endforeach

</div>

@endsection
