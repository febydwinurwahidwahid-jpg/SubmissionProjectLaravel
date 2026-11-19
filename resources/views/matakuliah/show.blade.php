
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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
        <strong>Jumlah SKS:</strong>
        {{ $matakuliah->sks }}
    </p>

    <p>
        <strong>Created At:</strong>
        {{ $matakuliah->created_at }}
    </p>

    <p>
        <strong>Updated At:</strong>
        {{ $matakuliah->updated_at }}
    </p>

    <br>

    <a href="{{ route('matakuliah.index') }}">
        Kembali ke Daftar
    </a>

</body>
</html>
