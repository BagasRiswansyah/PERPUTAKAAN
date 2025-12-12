<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuDigital extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'file_pdf',
        'deskripsi'
    ];
}
