@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Data Peminjaman</h3>

    <form action="{{ route('peminjaman_user.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label>Nama Buku</label>
            <input type="text" name="nama_buku" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
