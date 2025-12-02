<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 6px; }
        th { background: #f2f2f2; }
        h3 { text-align: center; }
    </style>
</head>
<body>

    <h3>LAPORAN KEHADIRAN SISWA</h3>

    <table>
        <thead>
            <tr>
                <th>Kelas</th>
                <th>Total Pertemuan</th>
                <th>Hadir</th>
                <th>Tidak Hadir</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $r)
                <tr>
                    <td>{{ $r['class_name'] }}</td>
                    <td>{{ $r['total_meetings'] }}</td>
                    <td>{{ $r['hadir'] }}</td>
                    <td>{{ $r['tidak_hadir'] }}</td>
                    <td>{{ $r['percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
