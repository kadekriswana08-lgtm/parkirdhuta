<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h4>📄 Riwayat Parkir</h4>

    <table class="table table-bordered">
        <tr class="table-dark">
            <th>Plat</th>
            <th>Jenis</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Total Bayar</th>
        </tr>

        @foreach($data as $p)
        <tr>
            <td>{{ $p->plat_nomor }}</td>
            <td>{{ $p->jenis_kendaraan }}</td>
            <td>{{ $p->jam_masuk }}</td>
            <td>{{ $p->jam_keluar }}</td>
            <td>Rp {{ number_format($p->total_bayar) }}</td>
        </tr>

        <th>Aksi</th>
        <td>
            <a href="/parkir/struk/{{ $p->id }}" class="btn btn-sm btn-danger">
                Cetak Struk
            </a>
        </td>

        @endforeach
    </table>
</div>

</body>
</html>
