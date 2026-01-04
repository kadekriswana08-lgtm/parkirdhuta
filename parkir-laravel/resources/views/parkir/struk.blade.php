<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        .center {
            text-align: center;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
        }
        td {
            padding: 2px 0;
        }
    </style>
</head>
<body>

<div class="center">
    <strong>PARKIR UMUM</strong><br>
    Jl. Contoh No. 123<br>
</div>

<div class="line"></div>

<table>
    <tr>
        <td>Plat</td>
        <td>: {{ $p->plat_nomor }}</td>
    </tr>
    <tr>
        <td>Jenis</td>
        <td>: {{ ucfirst($p->jenis_kendaraan) }}</td>
    </tr>
    <tr>
        <td>Masuk</td>
        <td>: {{ $p->jam_masuk }}</td>
    </tr>
    <tr>
        <td>Keluar</td>
        <td>: {{ $p->jam_keluar }}</td>
    </tr>
    <tr>
        <td>Lama</td>
        <td>: {{ $lamaJam }} jam</td>
    </tr>
    <tr>
        <td>Tarif/jam</td>
        <td>: Rp {{ number_format($p->tarif_per_jam) }}</td>
    </tr>
</table>

<div class="line"></div>

<table>
    <tr>
        <td><strong>Total Bayar</strong></td>
        <td><strong>: Rp {{ number_format($p->total_bayar) }}</strong></td>
    </tr>
</table>

<div class="line"></div>

<div class="center">
    {{ date('d-m-Y H:i') }}<br>
    <strong>Terima Kasih</strong>
</div>

</body>
</html>
