{{-- resources/views/student/payments.blade.php --}}
@extends('layouts.student')

@section('title', 'Pembayaran')
@section('page_title', 'Pembayaran')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5>Pembayaran Kursus</h5>
    <a href="{{ route('student.payments.create') }}" class="btn btn-primary">
        Bayar Kursus
    </a>
</div>

<div class="p-4 rounded-3 shadow-sm bg-white border">

    <!-- Tabel Riwayat Pembayaran -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kursus</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
    @forelse($payments as $p)
        <tr>
            <td>{{ $p->class->course->name ?? $p->class->name ?? '-' }}</td>

            <td>Rp {{ number_format($p->amount, 0, ',', '.') }}</td>

            <td>{{ ucfirst($p->method) }}</td>

            <td>
                <span class="badge 
                    @if($p->status == 'lunas') bg-success
                    @elseif($p->status == 'pending') bg-warning
                    @else bg-secondary
                    @endif
                ">
                    {{ ucfirst($p->status) }}
                </span>
            </td>

            <td>{{ $p->created_at->format('d/m/Y') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-muted py-3">
                Belum ada data pembayaran.
            </td>
        </tr>
    @endforelse
</tbody>


        </table>
    </div>

</div>

@endsection
