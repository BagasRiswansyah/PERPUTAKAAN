@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📖 {{ $buku_digital->judul }}</h3>

    <iframe 
        src="{{ asset('pdf/'.$buku_digital->file_pdf) }}" 
        width="100%" 
        height="600px"
        style="border: none;">
    </iframe>

    <a href="{{ route('buku_digital.index') }}" class="btn btn-secondary mt-3">⬅ Kembali</a>
</div>
@endsection
