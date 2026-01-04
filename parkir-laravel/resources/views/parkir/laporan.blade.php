<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendapatan Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">💰 Laporan Pendapatan Parkir</h5>
        </div>

        <div class="card-body">

            <!-- FILTER TANGGAL -->
            <form method="GET" class="row mb-3">
                <div class="col-md-4">
                    <input type="date" name="tanggal" class="form-control">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary">Filter</button>
                </div>
            </form>

            <!-- TOTAL PENDAPATAN -->
            <div class="alert alert-info">
                <strong>Total Pendapatan:</strong>
                Rp {{ number_format($totalPendapatan) }}
            </div>

            <a href="/parkir/laporan/cetak?tanggal={{ request('tanggal') }}" class="btn btn-danger mb-3">
                🖨 Cetak PDF
            </a>


            <!-- TABEL DATA -->
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Plat</th>
                        <th>Jenis</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                    <tr>
                        <td>{{ $p->plat_nomor }}</td>
                        <td>{{ ucfirst($p->jenis_kendaraan) }}</td>
                        <td>{{ $p->jam_masuk }}</td>
                        <td>{{ $p->jam_keluar }}</td>
                        <td>Rp {{ number_format($p->total_bayar) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
