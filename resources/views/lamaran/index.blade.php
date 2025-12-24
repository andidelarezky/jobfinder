<h2>Daftar Lamaran</h2>

<a href="/lamaran/create">Tambah Lamaran</a>

<table border="1" cellpadding="5">
<tr>
    <th>Lowongan</th>
    <th>Deskripsi</th>
    <th>CV</th>
    <th>Aksi</th>
</tr>

@foreach ($lamarans as $l)
<tr>
    <td>{{ $l->lowongan->posisi }}</td>
    <td>{{ $l->deskripsi_lamaran }}</td>
    <td>
        <a href="{{ asset('storage/'.$l->cv_file) }}" target="_blank">Lihat CV</a>
    </td>
    <td>
        <form action="/lamaran/{{ $l->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
