@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Anggota</h2>

    <form action="{{ route('anggota.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nomor Anggota --}}
        <div class="mb-3">
            <label class="form-label">Nomor Anggota</label>
            <div class="input-group">
                <input type="text" name="nomor_anggota" id="nomor_anggota" class="form-control" readonly placeholder="Klik Generate">
                <button type="button" id="generateNomor" class="btn btn-success">Generate</button>
            </div>
        </div>

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        {{-- NISN --}}
        <div class="mb-3">
            <label class="form-label">NISN</label>
            <input type="text" name="nisn" class="form-control" required>
        </div>

        {{-- Kelas --}}
        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <select name="kelas" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                <option value="X">X</option>
                <option value="XI">XI</option>
                <option value="XII">XII</option>
            </select>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        {{-- Telepon --}}
        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control">
        </div>

        {{-- Foto Siswa --}}
        <div class="mb-3">
            <label class="form-label">Foto Siswa</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        {{-- Status Keanggotaan --}}
        <div class="mb-3">
            <label class="form-label">Status Keanggotaan</label>
            <select name="status_keanggotaan" class="form-select" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

{{-- Script untuk generate nomor unik --}}
<script>
document.getElementById('generateNomor').addEventListener('click', function () {
    const nomor = 'AGT-' + Math.floor(100000 + Math.random() * 900000);
    document.getElementById('nomor_anggota').value = nomor;
});
</script>
@endsection
