@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">✏️ Edit Anggota</h2>

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nomor Anggota</label>
            <input type="text" name="nomor_anggota" class="form-control" value="{{ $anggota->nomor_anggota }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $anggota->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">NISN</label>
            <input type="text" name="nisn" class="form-control" value="{{ $anggota->nisn }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" value="{{ $anggota->kelas }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $anggota->email }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control">{{ $anggota->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ $anggota->telepon }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status_keanggotaan" class="form-select">
                <option value="aktif" {{ $anggota->status_keanggotaan == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $anggota->status_keanggotaan == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label><br>
            @if ($anggota->foto)
                <img src="{{ asset('storage/foto_anggota/'.$anggota->foto) }}" alt="Foto" width="80" class="mb-2">
            @endif
            <input type="file" name="foto" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
        </div>

        <button type="submit" class="btn btn-success">💾 Update</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
