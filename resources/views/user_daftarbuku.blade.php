@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">📚 Daftar Buku</h2>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>ISBN</th>
                <th>Jenis Buku</th>
                <th>Jumlah Tersedia</th>
                <th>Deskripsi</th>
                <th>Sinopsis</th>
                <th>Cover</th>
                <th>File PDF</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->penerbit ?? '-' }}</td>
                <td>{{ $buku->tahun_terbit ?? '-' }}</td>
                <td>{{ $buku->stok }}</td>
                <td>{{ $buku->isbn }}</td>
                <td>{{ $buku->jenis_buku ?? '-' }}</td>
                <td>{{ $buku->jumlah_tersedia ?? '-' }}</td>
                <td>{{ Str::limit($buku->deskripsi, 40) ?? '-' }}</td>
                <td>{{ Str::limit($buku->sinopsis, 40) ?? '-' }}</td>
                <td>
                    @if($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}" alt="Cover Buku" width="50" class="rounded">
                    @else
                        <span class="text-muted">Tidak ada</span>
                    @endif
                </td>
                <td>
                    @if($buku->file_pdf)
                        <a href="{{ asset($buku->file_pdf) }}" target="_blank" class="text-decoration-none">
                            Lihat PDF
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                
            </tr>
            @empty
            <tr>
                <td colspan="14" class="text-center text-muted">Belum ada data buku</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection