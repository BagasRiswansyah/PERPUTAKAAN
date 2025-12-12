@extends('layouts.app')

@section('content')
<div class="container">
    <h3>✏ Edit Buku Digital</h3>

    <a href="{{ route('buku_digital.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('buku_digital.update', $buku_digital->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" 
                           value="{{ old('judul', $buku_digital->judul) }}" required>
                </div>

                {{-- PENULIS --}}
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control"
                           value="{{ old('penulis', $buku_digital->penulis) }}">
                </div>

                {{-- DESKRIPSI --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi Buku</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $buku_digital->deskripsi) }}</textarea>
                </div>

                {{-- FILE PDF --}}
                <div class="mb-3">
                    <label class="form-label">Ganti File PDF (Opsional)</label>
                    <input type="file" name="file_pdf" class="form-control" accept="application/pdf">

                    <small class="text-muted d-block mt-2">
                        File sekarang: <strong>{{ $buku_digital->file_pdf ? basename($buku_digital->file_pdf) : '-' }}</strong>
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>

            </form>

        </div>
    </div>
</div>
@endsection
