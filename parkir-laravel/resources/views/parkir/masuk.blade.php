<form action="/parkir/masuk" method="POST">
    @csrf
    <input type="text" name="plat_nomor" placeholder="Plat Nomor" required>

    <select name="jenis_kendaraan" required>
        <option value="">Pilih Kendaraan</option>
        <option value="motor">Motor</option>
        <option value="mobil">Mobil</option>
    </select>

    <button type="submit">Masuk Parkir</button>
</form>
