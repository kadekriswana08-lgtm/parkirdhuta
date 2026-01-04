<!DOCTYPE html>
<html>
<head>
    <title>Laporan Parkir</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 6px; text-align: center; }
        .total { margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>

<h2>LAPORAN PENDAPATAN PARKIR</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Total Bayar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->plat_nomor }}</td>
            <td>{{ ucfirst($p->jenis_kendaraan) }}</td>
            <td>{{ $p->jam_masuk }}</td>
            <td>{{ $p->jam_keluar }}</td>
            <td>Rp {{ number_format($p->total_bayar) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="total">
    Total Pendapatan: Rp {{ number_format($totalPendapatan) }}
</div>

</body>
</html>
