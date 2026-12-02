<?php
namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatakuliahController extends Controller
{
    // Daftar mata kuliah
    public function index()
    {
        $matakuliahs = Matakuliah::all();

        return view('matakuliah.index', compact('matakuliahs'));
    }

    // Form tambah
    public function create()
    {
        return view('matakuliah.create');
    }

    // Simpan mata kuliah
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matakuliah' => [
                'required',
                'string',
                'max:20',
                'unique:matakuliahs,kode_matakuliah'
            ],

            'nama_matakuliah' => [
                'required',
                'string',
                'max:255'
            ],

            'sks' => [
                'required',
                'integer',
                'min:1',
                'max:6'
            ],
        ]);

        Matakuliah::create($validated);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // Detail mata kuliah
    public function show($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.show', compact('matakuliah'));
    }

    // Form edit
    public function edit($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.edit', compact('matakuliah'));
    }

    // Update mata kuliah
    public function update(Request $request, $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        $validated = $request->validate([
            'kode_matakuliah' => [
                'required',
                'string',
                'max:20',
                Rule::unique('matakuliahs', 'kode_matakuliah')
                    ->ignore($matakuliah->id)
            ],

            'nama_matakuliah' => [
                'required',
                'string',
                'max:255'
            ],

            'sks' => [
                'required',
                'integer',
                'min:1',
                'max:6'
            ],
        ]);

        $matakuliah->update($validated);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil diubah.');
    }
}
