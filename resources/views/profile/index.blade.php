@extends('layouts.app')

@section('content')
<div class="container">
    <h2>👤 Profil Admin Perpustakaan</h2>

    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title">{{ $user->name }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
            <p class="card-text"><strong>Role:</strong> {{ $user->role }}</p>
        </div>
    </div>

    <hr>

    <h4>📌 Informasi Umum</h4>
    <ul>
        <li>Kelola daftar buku (tambah, update, hapus)</li>
        <li>Kelola anggota perpustakaan</li>
        <li>Kelola peminjaman dan pengembalian buku</li>
        <li>Lihat laporan aktivitas perpustakaan</li>
    </ul>
</div>
@endsection
