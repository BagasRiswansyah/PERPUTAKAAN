<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanUser extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_buku';

    protected $fillable = [
        'nama_buku',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali'
    ];
}
