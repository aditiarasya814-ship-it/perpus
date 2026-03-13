<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tgl_mulai = $request->input('tgl_mulai');
        $tgl_selesai = $request->input('tgl_selesai');

        // Ambil data peminjaman dengan filter tanggal jika diisi
        $laporans = Peminjaman::with(['user', 'buku'])
            ->when($tgl_mulai, function ($query, $tgl_mulai) {
                return $query->whereDate('tanggal_pinjam', '>=', $tgl_mulai);
            })
            ->when($tgl_selesai, function ($query, $tgl_selesai) {
                return $query->whereDate('tanggal_pinjam', '<=', $tgl_selesai);
            })
            ->latest()
            ->get();

        return view('laporan.index', compact('laporans'));
    }
}