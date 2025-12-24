<h2>Form Lamaran</h2>

<form action="/lamaran" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Lowongan</label><br>
    <select name="lowongan_id">
        @foreach ($lowongans as $l)
            <option value="{{ $l->id }}">{{ $l->posisi }}</option>
        @endforeach
    </select><br><br>

    <label>Deskripsi Lamaran</label><br>
    <textarea name="deskripsi_lamaran"></textarea><br><br>

    <label>Upload CV</label><br>
    <input type="file" name="cv_file"><br><br>

    <button type="submit">Kirim Lamaran</button>
</form>
