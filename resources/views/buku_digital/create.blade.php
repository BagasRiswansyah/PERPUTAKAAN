@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📤 Upload Buku Digital</h3>

    <form action="{{ route('buku_digital.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>

        <label>Penulis</label>
        <input type="text" name="penulis" class="form-control">

        <label>File PDF</label>
        <input type="file" name="file_pdf" class="form-control" accept="application/pdf" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>

        <button type="submit" class="btn btn-primary mt-3">Upload</button>
    </form>
</div>
@endsection
