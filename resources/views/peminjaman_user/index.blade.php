@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>📚 List Buku Dipinjam</h3>

    <a href="{{ route('peminjaman_user.create') }}" class="btn btn-primary mb-3">
        + Tambah Peminjaman
    </a>

    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Buku</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_buku }}</td>
                <td>{{ $item->nama_peminjam }}</td>
                <td>{{ $item->tanggal_pinjam }}</td>
                <td>{{ $item->tanggal_kembali ?? '-' }}</td>

                <td>
                    <a href="{{ route('peminjaman_user.edit', $item->id) }}" 
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('peminjaman_user.destroy', $item->id) }}" 
                          method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data ini?')">
                                Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
