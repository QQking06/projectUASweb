@extends('layouts.admin')
@section('title','Tambah Pembayaran')

@section('content')
<h3 class="mb-4" style="color:#1E1E1E;">Tambah Pembayaran</h3>

<form action="{{ route('admin.payments.store') }}" method="POST" class="bg-white p-4 rounded-3 border" style="max-width:760px;">
    @csrf

    <div class="mb-3">
        <label class="form-label">Siswa</label>
        <select name="student_id" class="form-select" required>
            <option value="">Pilih siswa</option>
            @foreach($students as $s)
                <option value="{{ $s->id }}" {{ old('student_id') == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ $s->email }})</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <select name="class_id" class="form-select" required>
            <option value="">Pilih kelas</option>
            @foreach($classes as $c)
                <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->course->name ?? '-' }} — {{ $c->day }} ({{ \Carbon\Carbon::createFromFormat('H:i:s',$c->start_time)->format('H:i') }}–{{ \Carbon\Carbon::createFromFormat('H:i:s',$c->end_time)->format('H:i') }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input type="text" name="amount" id="amountInput" class="form-control" placeholder="Rp 0" value="{{ old('amount') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Metode</label>
        <select name="method" class="form-select" required>
            @foreach($methods as $m)
                <option value="{{ $m }}" {{ old('method') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach($statuses as $s)
                <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Catatan (opsional)</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border-radius:12px;">Simpan</button>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary" style="border-radius:12px;">Batal</a>
</form>

{{-- JS FORMAT RUPIAH --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    const amountInput = document.getElementById('amountInput');
    if(!amountInput) return;

    amountInput.addEventListener('input', function(e){
        let v = e.target.value.replace(/[^0-9]/g,'');
        if(v === '') { e.target.value = ''; return; }
        e.target.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(v);
    });

    // If returning old value like "2000000", format on load
    if(amountInput.value && amountInput.value.match(/^[0-9]+$/)) {
        amountInput.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(amountInput.value);
    }
});
</script>
@endsection
