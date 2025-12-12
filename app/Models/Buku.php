<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Buku extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'isbn',
        'deskripsi',
        'sinopsis',
        'jenis_buku',
        'jumlah_tersedia',
        'cover',
        'file_pdf',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
