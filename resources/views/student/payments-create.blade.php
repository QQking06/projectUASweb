{{-- resources/views/student/payments-create.blade.php --}}
@extends('layouts.student')

@section('title', 'Bayar Kursus')
@section('page_title', 'Bayar Kursus')

@section('content')

<style>
    .pay-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #E5E7EB;
        padding: 24px 24px 28px;
        max-width: 960px;
    }
    .pay-label { font-weight: 500; font-size: 0.95rem; margin-bottom: 4px; }
    .pay-input, .pay-select {
        border-radius: 999px; padding-inline: 18px; height: 46px;
        border: 1px solid #E5E7EB; background-color: #F9FAFB;
    }
    .pay-actions { margin-top: 22px; display: flex; gap: 10px; }
    .pay-btn-primary {
        flex: 1; border-radius: 999px; border: none; padding-block: 11px;
        background: #4B6BFB; color: #fff; font-weight: 500;
    }
    .pay-btn-secondary {
        flex: 1; border-radius: 999px; border: none; padding-block: 11px;
        background: #E5E7EB; color: #374151; font-weight: 500;
    }
</style>

<div class="pay-card">

    <h5 class="fw-semibold mb-3">Form Pembayaran</h5>

    <form action="{{ route('student.payments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Pilih Kursus --}}
<div class="mb-3">
    <label class="pay-label">Pilih Kursus</label>
    <select class="form-select pay-select" name="class_id" required>
        <option value="">Pilih kursus</option>

        @foreach($classes as $class)
            <option value="{{ $class->id }}">
                {{ $class->course->name }} - {{ $class->day }}
                ({{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }}
                 -
                 {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }})
            </option>
        @endforeach
    </select>
</div>

{{-- Jumlah Pembayaran --}}
<div class="mb-3">
    <label class="pay-label">Jumlah Pembayaran</label>

    <input
        type="text"
        id="amount_display"
        class="form-control pay-input"
        placeholder="Contoh: 2.000.000"
        autocomplete="off">

    <input type="hidden" name="amount" id="amount_real">
</div>

<script>
document.getElementById('amount_display').addEventListener('input', function(e) {
    let angka = this.value.replace(/[^0-9]/g, "");

    // angka asli disimpan untuk database
    document.getElementById('amount_real').value = angka;

    // format tampilan
    this.value = new Intl.NumberFormat('id-ID').format(angka);
});
</script>


{{-- Metode Pembayaran --}}
<div class="mb-3">
    <label class="pay-label">Metode Pembayaran</label>
    <select name="method" class="form-select pay-select" required>
        <option value="">Pilih metode</option>
        <option value="cash">Cash</option>
        <option value="transfer">Transfer Bank</option>
        <option value="online">Pembayaran Online</option>
    </select>
</div>


        {{-- UPLOAD BUKTI PEMBAYARAN --}}
        <div class="mb-2">
            <label class="pay-label">Upload Bukti Pembayaran (opsional)</label>

            <label class="pay-upload">
                <span id="file-label">Pilih file bukti pembayaran</span>
                <div class="btn btn-sm btn-light border-0">Pilih File</div>

                <input type="file"
                       name="receipt"
                       class="d-none"
                       onchange="document.getElementById('file-label').innerText =
                        this.files[0] ? this.files[0].name : 'Pilih file bukti pembayaran'">
            </label>
        </div>

        {{-- TOMBOL --}}
        <div class="pay-actions">
            <a href="{{ route('student.payments') }}" class="pay-btn-secondary text-center text-decoration-none">
                Batal
            </a>
            <button type="submit" class="pay-btn-primary">
                Simpan
            </button>
        </div>

    </form>

</div>

@endsection
