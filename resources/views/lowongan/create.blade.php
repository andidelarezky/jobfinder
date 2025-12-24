<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lowongan</title>
</head>
<body>

<h1>Tambah Lowongan</h1>

<form action="{{ route('lowongan.store') }}" method="POST">
    @csrf

    <label>Posisi</label><br>
    <input type="text" name="posisi"><br><br>

    <label>Perusahaan</label><br>
    <input type="text" name="perusahaan"><br><br>

    <label>Lokasi Kerja</label><br>
    <input type="text" name="lokasi_kerja"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"></textarea><br><br>

    <label>Gaji</label><br>
    <input type="number" name="gaji"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
