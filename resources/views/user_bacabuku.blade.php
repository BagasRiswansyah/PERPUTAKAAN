@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">📚 Daftar Buku Digital</h2>

    <table class="table table-bordered table-striped align-middle text-center ">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Deskripsi</th>
                <th>Baca</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $index => $buku)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td style="max-width:260px; white-space:normal;">{{ \Illuminate\Support\Str::limit($buku->deskripsi, 120) }}</td>

                <td>
                    @if($buku->file_pdf && file_exists(public_path($buku->file_pdf)))
                        <a href="{{ asset($buku->file_pdf) }}" target="_blank" class="btn btn-success btn-sm">📖 Baca</a>
                    @else
                        <span class="text-muted">Tidak ada file</span>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data buku</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
