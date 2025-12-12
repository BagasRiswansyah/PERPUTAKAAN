@extends('layouts.app')

@section('content')
<div class="container">
    <h2>👥 Daftar Anggota</h2>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary mb-3">+ Tambah Anggota</a>
    <form action="{{ route('anggota.import') }}" method="POST" enctype="multipart/form-data" class="mb-3">
    @csrf
    <div class="input-group" style="max-width: 400px;">
        <input type="file" name="file" class="form-control" required>
        <button class="btn btn-success">📥 Import Excel</button>
    </div>
</form>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No. Anggota</th>
                <th>Nama</th>
                <th>NISN</th>
                <th>Kelas</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Foto</th>
                <th>Status Keanggotaan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($anggotas as $anggota)
            <tr>
                <td>{{ $anggota->nomor_anggota }}</td>
                <td>{{ $anggota->nama }}</td>
                <td>{{ $anggota->nisn }}</td>
                <td>{{ $anggota->kelas }}</td>
                <td>{{ $anggota->email }}</td>
                <td>{{ $anggota->alamat }}</td>
                <td>{{ $anggota->telepon }}</td>

                {{-- Foto --}}
                <td>
                    @if ($anggota->foto)
                        <img src="{{ asset('storage/foto_anggota/' . $anggota->foto) }}" 
                             width="60" height="60" 
                             style="object-fit: cover; border-radius: 8px;">
                    @else
                        <span class="text-muted">Belum ada foto</span>
                    @endif
                </td>

                <td>
                    @if ($anggota->status_keanggotaan == 'aktif')
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('anggota.destroy', $anggota->id) }}"
                          method="POST"
                          style="display: inline-block;"
                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                    

                </td>
            </tr>

            @empty
            <tr>
                <td colspan="10" class="text-center">Belum ada data anggota</td>
            </tr>
            @endforelse
        </tbody>

    </table>
</div>
@endsection
