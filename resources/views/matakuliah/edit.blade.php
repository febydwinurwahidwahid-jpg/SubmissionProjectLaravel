
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah</title>
</head>
<body>
    <h1>Form Edit Mata Kuliah</h1>

    <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Mata Kuliah</label><br>
        <input type="text" name="kode_matakuliah"
               value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}">

        @error('kode_matakuliah')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Mata Kuliah</label><br>
        <input type="text" name="nama_matakuliah"
               value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}">

        @error('nama_matakuliah')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Jumlah SKS</label><br>
        <input type="number" name="sks"
               value="{{ old('sks', $matakuliah->sks) }}"
               min="1" max="6">

        @error('sks')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Update</button>

        <a href="{{ route('matakuliah.index') }}">Kembali</a>
    </form>
</body>
</html>
