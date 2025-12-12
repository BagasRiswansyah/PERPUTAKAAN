@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">📊 Dashboard</h4>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success mb-4" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="p-5 mb-4 bg-success text-white rounded-3 shadow text-center">
                        <h3 class="fw-bold">📖 Assalamu'alaikum, Selamat Datang di Perpustakaan Digital SMK Madinatulquran</h3>
                        <p class="lead">"Belajar adalah ibadah, membaca adalah cahaya. Mari kita rajin menuntut ilmu dari berbagai sumber."</p>
                    </div>

                    <div class="row g-3">
                        <!-- Data Buku -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3">
                                <div class="mb-2 fs-1">📚</div>
                                <h6 class="fw-bold">Data Buku</h6>
                                <p class="text-muted small mb-2">Kelola semua data buku perpustakaan.</p>
                                <a href="{{ url('/buku') }}" class="btn btn-sm btn-primary">Kelola Buku</a>
                            </div>
                        </div>

                        <!-- Data Anggota -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3">
                                <div class="mb-2 fs-1">👥</div>
                                <h6 class="fw-bold">Data Anggota</h6>
                                <p class="text-muted small mb-2">Lihat dan kelola anggota perpustakaan.</p>
                                <a href="{{ url('/anggota') }}" class="btn btn-sm btn-success">Kelola Anggota</a>
                            </div>
                        </div>

                        <!-- Data Peminjaman -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100 text-center p-3">
                                <div class="mb-2 fs-1">📌</div>
                                <h6 class="fw-bold">Data Peminjaman</h6>
                                <p class="text-muted small mb-2">Pantau transaksi peminjaman & pengembalian.</p>
                                <a href="{{ url('/peminjaman') }}" class="btn btn-sm btn-warning text-white">Kelola Peminjaman</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                           class="btn btn-outline-danger btn-sm">
                            Logout
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>

                <div class="card bg-light shadow-sm text-center p-4">
                    <blockquote class="blockquote mb-0">
                        <p class="fst-italic">
                            “Barangsiapa menempuh jalan untuk mencari ilmu, 
                            Allah akan mudahkan baginya jalan menuju surga.(HR. Muslim)”
                        </p>
                    </blockquote>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
