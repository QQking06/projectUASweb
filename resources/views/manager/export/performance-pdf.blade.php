<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kinerja Instruktur</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background: #efefef; }
        h3 { text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>

<h3>LAPORAN KINERJA INSTRUKTUR</h3>

<table>
    <thead>
        <tr>
            <th>Nama Instruktur</th>
            <th>Kursus</th>
            <th>Jumlah Siswa</th>
            <th>Nilai Rata-rata</th>
            <th>Rating</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['name'] }}</td>
            <td>{{ $row['course'] }}</td>
            <td>{{ $row['students'] }}</td>
            <td>{{ $row['average_score'] }}</td>
            <td>{{ $row['rating'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
