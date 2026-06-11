<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\barang as Barang;
use App\Models\Pengembalian;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input Keamanan
        $request->validate([
            'barang_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_kembali_tenggat' => 'required|date|after:today',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // 2. Cek Stok Apakah Cukup
        if ($barang->stock < $request->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        // 3. Simpan ke data Peminjaman
        Peminjaman::create([
            'user_id' => auth()->id(),
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => now(),
            'tanggal_kembali_tenggat' => $request->tanggal_kembali_tenggat,
            'status' => 'dipinjam'
        ]);

        // 4. Kurangi Stok Barang
        $barang->decrement('stock', $request->jumlah);
        if ($barang->stock == 0) {
            $barang->update(['status' => 'habis']);
        }

        return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil dilakukan!');
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'kembali') {
            return back()->with('error', 'Barang ini sudah dikembalikan.');
        }

        // 1. Update status peminjaman ke kembali
        $peminjaman->update(['status' => 'kembali']);

        // 2. Kembalikan stok barang
        $barang = Barang::findOrFail($peminjaman->barang_id);
        $barang->increment('stock', $peminjaman->jumlah);
        if ($barang->stock > 0) {
            $barang->update(['status' => 'tersedia']);
        }

        // 3. Catat di tabel pengembalian
        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_dikembangkan' => now(),
            'kondisi_barang' => 'baik',
            'petugas_id' => auth()->id(),
        ]);

        return back()->with('success', 'Pengembalian barang berhasil diselesaikan!');
    }

    public function riwayat()
    {
        $this->autoSeedRiwayatIfEmpty();

        $riwayats = Peminjaman::with(['user', 'barang'])
            ->where('status', 'kembali')
            ->latest()
            ->get();

        return view('riwayat', compact('riwayats'));
    }

    private function autoSeedRiwayatIfEmpty()
    {
        $kembaliExist = Peminjaman::where('status', 'kembali')->exists();
        if (!$kembaliExist) {
            $user = \App\Models\User::first();
            $tablet = Barang::where('nama_barang', 'like', '%Tablet%')->first();
            if ($user && $tablet) {
                $peminjaman = Peminjaman::create([
                    'user_id' => $user->id,
                    'barang_id' => $tablet->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => Carbon::now()->subDays(10),
                    'tanggal_kembali_tenggat' => Carbon::now()->subDays(7),
                    'status' => 'kembali',
                ]);

                Pengembalian::create([
                    'peminjaman_id' => $peminjaman->id,
                    'tanggal_dikembangkan' => Carbon::now()->subDays(7),
                    'kondisi_barang' => 'baik',
                    'petugas_id' => $user->id,
                ]);
            }
        }
    }
}
