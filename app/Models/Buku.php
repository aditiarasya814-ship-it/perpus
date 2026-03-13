<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya 'bukus' (jamak) sesuai di phpMyAdmin kamu
    protected $table = 'bukus';

    // Isi fillable harus sesuai dengan nama kolom di phpMyAdmin Sya
    protected $fillable = [
        'judul', 
        'penulis', 
        'penerbit', 
        'tahun_terbit', // Sesuai di database
        'stok'
    ];

    // Relasi ke Peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
}