<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();

        $peminjamen = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->get();

        return view('peminjaman.index', compact('bukus', 'peminjamen'));
    }

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok > 0) {

            Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $buku->id,
                'tanggal_pinjam' => now(),
                'status' => 'dipinjam'
            ]);

            $buku->decrement('stok');
        }

        return back();
    }

    public function transaksi()
    {
        $peminjamen = Peminjaman::with('user', 'buku')->get();
        return view('transaksi.index', compact('peminjamen'));
    }

    public function kembali($id)
    {
        $pinjam = Peminjaman::findOrFail($id);

        if ($pinjam->status == 'dipinjam') {

            $pinjam->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()
            ]);

            $pinjam->buku->increment('stok');
        }

        return back();
    }
}
