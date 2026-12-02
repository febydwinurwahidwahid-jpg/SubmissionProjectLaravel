<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan data barang
    public function index()
    {
        $barang = Barang::all();

        return view('barang.index', compact('barang'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        return view('barang.create');
    }

    // Menyimpan data barang
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang',
            'nama_barang' => 'required',
            'kategori_barang' => 'required',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_barang' => $request->kategori_barang,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil disimpan!');
    }
}
