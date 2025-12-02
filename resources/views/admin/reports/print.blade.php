<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran - Sekolah Musik Harmony</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .info {
            margin-bottom: 10px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #555;
            padding: 6px;
        }

        th {
            background: #f1f1f1;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
            color: #555;
        }
    </style>
</head>

<body>

    <h2>LAPORAN PEMBAYARAN</h2>

    <div class="info">
        Dicetak: {{ now()->format('d M Y, H:i') }} <br>
        Total Transaksi: {{ $payments->count() }} <br>
        Total Pembayaran: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Metode</th>
                <th>Status</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>

        <tbody>
@foreach($payments as $p)
    @php
        $cls = $p->class;
        $labelKelas = '-';

        if ($cls && $cls->course) {
            $startTime = \Carbon\Carbon::createFromFormat('H:i:s', $cls->start_time)->format('H:i');
            $endTime   = \Carbon\Carbon::createFromFormat('H:i:s', $cls->end_time)->format('H:i');

            // FIX: gunakan '-' biasa + concat string
            $labelKelas = 
                $cls->course->name . ' — ' . $cls->day . 
                ' (' . $startTime . '-' . $endTime . ')';
        }
    @endphp

    <tr>
        <td>{{ $p->created_at->format('d/m/Y') }}</td>
        <td>{{ $p->student->name ?? '-' }}</td>
        <td>{{ $labelKelas }}</td>
        <td>{{ ucfirst($p->method) }}</td>
        <td>{{ ucfirst($p->status) }}</td>
        <td class="text-right">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
    </tr>
@endforeach
</tbody>
    </table>

    <div class="footer">
        Sistem Informasi Sekolah Musik Harmony
    </div>

</body>
</html>
