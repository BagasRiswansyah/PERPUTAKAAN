<?php

namespace App\Imports;

use App\Models\Anggota;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AnggotaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Anggota([
            'nomor_anggota'        => $row['nomor_anggota'],
            'nama'                => $row['nama'],
            'nisn'                => $row['nisn'],
            'kelas'               => $row['kelas'],
            'email'               => $row['email'],
            'alamat'              => $row['alamat'],
            'telepon'             => $row['telepon'],
            'status_keanggotaan'  => $row['status_keanggotaan'] ?? 'aktif',
            'foto'                => null, // Foto manual saja nanti
        ]);
    }
}
