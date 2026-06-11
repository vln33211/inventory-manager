<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\barang as Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('katalog', compact('barangs'));
    }

    public function create()
    {
        return view('admin.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'stock' => $request->stock,
            'status' => $request->stock > 0 ? 'tersedia' : 'habis',
        ]);

        return redirect()->route('dashboard')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'stock' => $request->stock,
            'status' => $request->stock > 0 ? 'tersedia' : 'habis',
        ]);

        return redirect()->route('katalog')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('katalog')->with('success', 'Barang berhasil dihapus!');
    }
}
