<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statistik Kursus</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background: #efefef; }
        h3 { text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h3>STATISTIK KURSUS</h3>

    <table>
        <thead>
            <tr>
                <th>Kursus</th>
                <th>Jumlah Siswa</th>
                <th>Tingkat Kelulusan</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($statistics as $s)
            <tr>
                <td>{{ $s['course_name'] }}</td>
                <td>{{ $s['total_students'] }}</td>
                <td>{{ $s['pass_rate'] }}%</td>
                <td>Rp {{ number_format($s['revenue'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
