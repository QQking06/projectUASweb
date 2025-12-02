@extends('layouts.admin')
@section('title', 'Edit Kursus')

@section('content')

<h3 class="mb-4" style="color:#1E1E1E;">Edit Kursus</h3>

<form action="{{ route('admin.courses.update', $course->id) }}" method="POST" 
      class="bg-white p-4 rounded-3 border" style="max-width:600px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kursus</label>
        <input type="text" name="name" value="{{ $course->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Durasi</label>
        <input type="text" name="duration" value="{{ $course->duration }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Biaya</label>
        <input type="text" name="price" id="priceInput"
               value="{{ $course->price }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Instruktur</label>
        <select name="instructor_id" class="form-select">
            @foreach ($instructors as $ins)
                <option value="{{ $ins->id }}" 
                        {{ $course->instructor_id == $ins->id ? 'selected' : '' }}>
                    {{ $ins->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary" style="background:#4B6BFB; border-radius:12px;">Update</button>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary" style="border-radius:12px;">Batal</a>

</form>

<script>
    const priceInput = document.getElementById('priceInput');

    priceInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^0-9]/g, '');
        value = new Intl.NumberFormat('id-ID').format(value);
        e.target.value = value ? `Rp ${value}` : '';
    });
</script>

@endsection
