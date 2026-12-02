
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Jurusan</title>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>
    <p>Silakan ubah data jurusan pada form berikut.</p>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('jurusan.update', $jurusan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <p>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode"
                   value="{{ old('kode', $jurusan->kode) }}">
        </p>

        <p>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama"
                   value="{{ old('nama', $jurusan->nama) }}">
        </p>

        <p>
            <label>Jenjang</label><br>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>

                @foreach (['S1', 'S2', 'S3'] as $jenjang)
                    <option value="{{ $jenjang }}"
                        @selected(old('jenjang', $jurusan->jenjang) == $jenjang)>
                        {{ $jenjang }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Akreditasi</label><br>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>

                @foreach (['Unggul', 'Baik Sekali', 'Baik', 'Tidak Terakreditasi'] as $akreditasi)
                    <option value="{{ $akreditasi }}"
                        @selected(old('akreditasi', $jurusan->akreditasi) == $akreditasi)>
                        {{ $akreditasi }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Keterangan</label><br>
            <textarea name="keterangan">{{ old('keterangan', $jurusan->keterangan) }}</textarea>
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>
