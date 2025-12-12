@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Buku</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="judul">Judul Buku</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="penulis">Penulis</label>
            <input type="text" name="penulis" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="penerbit">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="jumlah">Jumlah</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="isbn">ISBN</label>
            <input type="text" name="isbn" id="isbn" class="form-control" value="{{ old('isbn', $buku->isbn ?? '') }}">
        </div>

        {{-- Tambahan --}}
        <div class="form-group mb-3">
            <label for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Tuliskan deskripsi singkat buku"></textarea>
        </div>

        <div class="form-group mb-3">
            <label for="cover">Cover Buku (Gambar)</label>
            <input type="file" name="cover" id="cover" class="form-control" accept="image/*">
        </div>

        <div class="form-group mb-3">
            <label for="sinopsis">Sinopsis</label>
            <textarea name="sinopsis" id="sinopsis" class="form-control" rows="3" placeholder="Tuliskan sinopsis buku"></textarea>
        </div>

        <div class="form-group mb-3">
            <label for="jenis_buku">Jenis Buku</label>
            <select name="jenis_buku" id="jenis_buku" class="form-control">
                <option value="">-- Pilih Jenis Buku --</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Non-Fiksi">Non-Fiksi</option>
                <option value="Pelajaran">Pelajaran</option>
                <option value="Referensi">Referensi</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="jumlah_tersedia">Jumlah Tersedia</label>
            <input type="number" name="jumlah_tersedia" id="jumlah_tersedia" class="form-control" required>
        </div>

        <div class="form-group mb-4">
            <label for="file_pdf">Upload Buku Digital (PDF)</label>
            <input type="file" name="file_pdf" class="form-control" accept="application/pdf">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
