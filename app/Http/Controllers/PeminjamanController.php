<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['anggota', 'buku'])->get();
        return view('peminjaman.peminjaman', compact('peminjamans'));
    }

    public function create()
    {
        $bukus = Buku::all();
        $anggotas = Anggota::all();
        return view('peminjaman.create', compact('bukus', 'anggotas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id'     => 'required|exists:anggotas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'         => 'nullable|in:dipinjam,dikembalikan',
        ]);
        
        if (!isset($data['status'])) {
            $data['status'] = 'dipinjam';
        }

        Peminjaman::create($data);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('peminjaman.edit', compact('peminjaman', 'anggota', 'buku'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'anggota_id'     => 'required|exists:anggotas,id',
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'         => 'required|in:dipinjam,dikembalikan',
        ]);

        $peminjaman->update($data);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
