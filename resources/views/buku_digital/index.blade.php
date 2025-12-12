@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📚 Daftar Buku Digital</h3>

    <a href="{{ route('buku_digital.create') }}" class="btn btn-primary mb-3">+ Upload Buku</a>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Deskripsi</th>
                <th>Baca</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->judul }}</td>
                <td>{{ $row->penulis }}</td>
                <td style="max-width:260px; white-space:normal;">{{ \Illuminate\Support\Str::limit($row->deskripsi, 120) }}</td>

                <td>
                    @if($row->file_pdf && file_exists(public_path($row->file_pdf)))
                        <a href="{{ asset($row->file_pdf) }}" target="_blank" class="btn btn-success btn-sm">📖 Baca</a>
                    @else
                        <span class="text-muted">Tidak ada file</span>
                    @endif
                </td>

                <td class="d-flex justify-content-center gap-2">
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <a href="{{ route('buku_digital.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('buku_digital.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    @else
                        <span class="text-muted">-</span>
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
