@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Peminjaman</h3>

    <form action="{{ route('peminjaman_user.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Buku</label>
            <input type="text" name="nama_buku" class="form-control" 
                   value="{{ $peminjaman->nama_buku }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" 
                   value="{{ $peminjaman->nama_peminjam }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" 
                   value="{{ $peminjaman->tanggal_pinjam }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control"
                   value="{{ $peminjaman->tanggal_kembali }}">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
