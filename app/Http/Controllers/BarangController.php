<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|unique:barangs,kode',
            'stok' => 'required|integer|min:0',
            'lokasi_rak' => 'required'
        ]);

        Barang::create($request->all());
        return redirect()->back()->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'lokasi_rak' => 'required'
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->only(['nama', 'lokasi_rak']));

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->back()->with('info', 'Barang berhasil dipindahkan ke sampah');
    }

    public function trash()
    {
        $barangs = Barang::onlyTrashed()->get();
        return view('barang.trash', compact('barangs'));
    }

    public function restore($id)
    {
        $barang = Barang::withTrashed()->findOrFail($id);
        $barang->restore();

        return redirect()->back()->with('success', 'Barang berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $barang = Barang::withTrashed()->findOrFail($id);
        $barang->forceDelete();

        return redirect()->back()->with('success', 'Barang dihapus secara permanen.');
    }
}
