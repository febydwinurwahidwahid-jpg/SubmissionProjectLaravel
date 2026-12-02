<?php
namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    // Menampilkan daftar jurusan
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('jurusan.create');
    }

    // Menyimpan data jurusan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                'unique:jurusans,kode'
            ],

            'nama' => [
                'required',
                'string',
                'max:255'
            ],

            'jenjang' => [
                'required',
                Rule::in(['S1', 'S2', 'S3'])
            ],

            'akreditasi' => [
                'required',
                Rule::in([
                    'Unggul',
                    'Baik Sekali',
                    'Baik',
                    'Tidak Terakreditasi'
                ])
            ],

            'keterangan' => [
                'nullable',
                'string'
            ],
        ]);

        Jurusan::create($validated);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    // Memperbarui data jurusan
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jurusans', 'kode')->ignore($jurusan->id)
            ],

            'nama' => [
                'required',
                'string',
                'max:255'
            ],

            'jenjang' => [
                'required',
                Rule::in(['S1', 'S2', 'S3'])
            ],

            'akreditasi' => [
                'required',
                Rule::in([
                    'Unggul',
                    'Baik Sekali',
                    'Baik',
                    'Tidak Terakreditasi'
                ])
            ],

            'keterangan' => [
                'nullable',
                'string'
            ],
        ]);

        $jurusan->update($validated);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
