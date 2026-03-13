<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman (Pemisahan Admin & User Tetap Terjaga)
    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'admin') {
            // Admin melihat semua riwayat
            $peminjamans = Peminjaman::with(['user', 'buku'])->latest()->get();
        } else {
            // User hanya melihat miliknya sendiri
            $peminjamans = Peminjaman::with(['user', 'buku'])
                            ->where('user_id', $user->id)
                            ->latest()
                            ->get();
        }

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        // Hitung otomatis 7 hari (Sesuai fungsi asli kamu)
        $tanggal_kembali = date('Y-m-d', strtotime($request->tanggal_pinjam . ' + 7 days'));

        Peminjaman::create([
            'user_id' => Auth::id(), 
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        // Kurangi stok otomatis
        $buku = Buku::find($request->buku_id);
        if ($buku) {
            $buku->decrement('stok');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dipinjam!');
    }

    // Update Status Kembali (Disamakan dengan status di Database)
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status == 'dipinjam') {
            // Menggunakan status 'kembali' agar sinkron dengan Database
            $peminjaman->update(['status' => 'kembali']);

            // Menambah stok buku kembali secara otomatis
            if ($peminjaman->buku) {
                $peminjaman->buku->increment('stok');
            }
            
            return redirect()->route('peminjaman.index')->with('success', 'Buku telah dikembalikan!');
        }

        return redirect()->route('peminjaman.index');
    }
}