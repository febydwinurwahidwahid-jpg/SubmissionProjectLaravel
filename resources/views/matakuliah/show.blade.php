
<!DOCTYPE html>
<html>
<head>
    <title>Detail Mata Kuliah</title>
</head>
<body>

    <h1>Detail Mata Kuliah</h1>

    <p>
        <strong>Kode Mata Kuliah:</strong>
        {{ $matakuliah->kode_matakuliah }}
    </p>

    <p>
        <strong>Nama Mata Kuliah:</strong>
        {{ $matakuliah->nama_matakuliah }}
    </p>

    <p>
        <strong>SKS:</strong>
        {{ $matakuliah->sks }}
    </p>

    <a href="{{ route('matakuliah.index') }}">Kembali</a>

</body>
</html>
