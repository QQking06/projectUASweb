{{-- resources/views/student/grades.blade.php --}}
@extends('layouts.student')

@section('title', 'Nilai & Catatan')
@section('page_title', 'Nilai & Catatan')

@section('content')

<div class="p-4 rounded-3 shadow-sm bg-white border">

    <h5 class="mb-3">Nilai & Catatan Perkembangan</h5>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Minggu</th>
                    <th>Nilai</th>
                    <th>Feedback</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @if($grades->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                            Belum ada data nilai.
                        </td>
                    </tr>
                @else
                    @foreach ($grades as $grade)
                        <tr>
                            <td>Minggu {{ $grade->week }}</td>
                            <td>{{ $grade->score }}</td>
                            <td>{{ $grade->feedback ?? '-' }}</td>
                            <td>{{ date('d/m/Y', strtotime($grade->date)) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>

        </table>
    </div>

</div>

@endsection
