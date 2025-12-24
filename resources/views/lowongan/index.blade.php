<!DOCTYPE html>
<html>
<head>
    <title>Data Lowongan</title>
</head>
<body>

<h1>Daftar Lowongan</h1>

<a href="{{ route('lowongan.create') }}">+ Tambah Lowongan</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Posisi</th>
        <th>Perusahaan</th>
        <th>Lokasi</th>
        <th>Aksi</th>
    </tr>

    @foreach ($lowongans as $l)
    <tr>
        <td>{{ $l->posisi }}</td>
        <td>{{ $l->perusahaan }}</td>
        <td>{{ $l->lokasi_kerja }}</td>
        <td>
            <a href="{{ route('lowongan.edit', $l->id) }}">Edit</a>

            <form action="{{ route('lowongan.destroy', $l->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
