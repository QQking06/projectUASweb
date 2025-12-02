<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; }
        th { background: #efefef; }
        h3 { text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h3>LAPORAN KEUANGAN</h3>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Total Pendapatan</th>
                <th>Transfer</th>
                <th>Tunai</th>
                <th>Total Transaksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($reports as $r)
            <tr>
                <td>{{ date('F Y', strtotime($r->bulan.'-01')) }}</td>
                <td>Rp {{ number_format($r->total_pendapatan,0,',','.') }}</td>
                <td>Rp {{ number_format($r->total_transfer,0,',','.') }}</td>
                <td>Rp {{ number_format($r->total_cash,0,',','.') }}</td>
                <td>{{ $r->total_transaksi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
