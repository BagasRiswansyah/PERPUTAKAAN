<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanUser;
use Illuminate\Http\Request;

class PeminjamanUserController extends Controller
{
    public function index()
    {
        $data = PeminjamanUser::all();
        return view('peminjaman_user.index', compact('data'));
    }

    public function create()
    {
        return view('peminjaman_user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_buku' => 'required',
            'nama_peminjam' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date'
        ]);

        PeminjamanUser::create($request->all());

        return redirect()->route('peminjaman_user.index')
                         ->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    public function edit(PeminjamanUser $peminjaman_user)
    {
        return view('peminjaman_user.edit', [
            'peminjaman' => $peminjaman_user
        ]);
    }

    public function update(Request $request, PeminjamanUser $peminjaman_user)
    {
        $request->validate([
            'nama_buku' => 'required',
            'nama_peminjam' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date'
        ]);

        $peminjaman_user->update($request->all());

        return redirect()->route('peminjaman_user.index')
                         ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(PeminjamanUser $peminjaman_user)
    {
        $peminjaman_user->delete();

        return redirect()->route('peminjaman_user.index')
                         ->with('success', 'Data berhasil dihapus!');
    }
}
