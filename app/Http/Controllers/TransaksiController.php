<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['barang', 'user'])->latest()->get();
        $barangs = Barang::all();
        return view('transaksi.index', compact('transaksis', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'tipe_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $barang = Barang::where('id', $request->barang_id)
                    ->lockForUpdate()
                    ->first();

                if ($request->tipe_transaksi == 'keluar') {
                    if ($barang->stok < $request->jumlah) {
                        throw new \Exception("Stok tidak mencukupi!");
                    }
                    $barang->decrement('stok', $request->jumlah);
                } else {
                    $barang->increment('stok', $request->jumlah);
                }

                Transaksi::create([
                    'barang_id' => $request->barang_id,
                    'id_user' => auth()->id(),
                    'tipe_transaksi' => $request->tipe_transaksi,
                    'jumlah' => $request->jumlah,
                    'tanggal' => now(),
                ]);
            });

            return redirect()->back()->with('success', 'Transaksi berhasil dicatat.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return redirect()->back()->with('info', 'Riwayat transaksi dihapus');
    }

    public function trash()
    {
        $transaksis = Transaksi::onlyTrashed()->with('barang')->get();
        return view('transaksi.trash', compact('transaksis'));
    }

    public function restore($id)
    {
        $transaksi = Transaksi::withTrashed()->findOrFail($id);
        $transaksi->restore();

        return redirect()->back()->with('success', 'Riwayat transaksi dipulihkan.');
    }

    public function forceDelete($id)
    {
        $transaksi = Transaksi::withTrashed()->findOrFail($id);
        $transaksi->forceDelete();

        return redirect()->back()->with('success', 'Data transaksi dihapus permanen dari sistem.');
    }
}
