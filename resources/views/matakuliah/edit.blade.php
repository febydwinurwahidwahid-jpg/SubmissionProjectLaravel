
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Mata Kuliah</title>
</head>
<body>

    <h1>Ubah Mata Kuliah</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('matakuliah.update', $matakuliah->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <p>
            <label>Kode Mata Kuliah</label><br>
            <input type="text" name="kode_matakuliah"
                   value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}">
        </p>

        <p>
            <label>Nama Mata Kuliah</label><br>
            <input type="text" name="nama_matakuliah"
                   value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}">
        </p>

        <p>
            <label>SKS</label><br>
            <input type="number" name="sks"
                   value="{{ old('sks', $matakuliah->sks) }}"
                   min="1" max="6">
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('matakuliah.index') }}">Batal</a>

    </form>

</body>
</html>
