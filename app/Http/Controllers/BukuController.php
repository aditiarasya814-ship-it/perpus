<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $filterKategori = $request->input('filter_kategori');

        $bukus = Buku::query()
            ->when($cari, function ($query, $cari) {
                return $query->where(function($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('penulis', 'like', "%{$cari}%")
                      ->orWhere('penerbit', 'like', "%{$cari}%");
                });
            })
            ->when($filterKategori, function ($query, $filterKategori) {
                // Tetap menggunakan kategori sesuai logika kamu
                return $query->where('kategori', $filterKategori);
            })
            ->latest()
            ->get();

        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required', // Tetap dipertahankan
            'stok' => 'required|numeric',
        ]);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'kategori' => 'required',
            'stok' => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }

    public function restok(Request $request, $id)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);
        $buku = Buku::findOrFail($id);
        $buku->increment('stok', $request->jumlah);
        return redirect()->back()->with('success', 'Stok buku berhasil ditambah!');
    }
}