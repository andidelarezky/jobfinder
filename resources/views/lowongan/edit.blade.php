<!DOCTYPE html>
<html>
<head>
    <title>Edit Lowongan</title>
</head>
<body>

<h1>Edit Lowongan</h1>

<form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Posisi</label><br>
    <input type="text" name="posisi" value="{{ $lowongan->posisi }}"><br><br>

    <label>Perusahaan</label><br>
    <input type="text" name="perusahaan" value="{{ $lowongan->perusahaan }}"><br><br>

    <label>Lokasi Kerja</label><br>
    <input type="text" name="lokasi_kerja" value="{{ $lowongan->lokasi_kerja }}"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi">{{ $lowongan->deskripsi }}</textarea><br><br>

    <label>Gaji</label><br>
    <input type="number" name="gaji" value="{{ $lowongan->gaji }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
