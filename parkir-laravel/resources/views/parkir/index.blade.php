<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Parkir</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">🚗 Sistem Manajemen Parkir</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <a href="/parkir/laporan" class="btn btn-warning mb-3">
                📊 Lihat Laporan Pendapatan
            </a>


            <!-- FORM PARKIR MASUK -->
            <form action="/parkir/masuk" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Plat Nomor</label>
                    <input type="text" name="plat_nomor" class="form-control" placeholder="Contoh: DK 1234 AB" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="motor">Motor</option>
                        <option value="mobil">Mobil</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    ➕ Masuk Parkir
                </button>
            </form>

            <hr>

            <!-- TABEL PARKIR -->
            <h5 class="mt-3">Kendaraan Sedang Parkir</h5>

            <table class="table table-bordered table-striped mt-2">
                <thead class="table-dark">
                    <tr>
                        <th>Plat</th>
                        <th>Jenis</th>
                        <th>Jam Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                        <tr>
                            <td>{{ $p->plat_nomor }}</td>
                            <td>{{ ucfirst($p->jenis_kendaraan) }}</td>
                            <td>{{ $p->jam_masuk }}</td>
                            <td>
                                <a href="/parkir/keluar/{{ $p->id }}" class="btn btn-danger btn-sm">
                                    Keluar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada kendaraan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
