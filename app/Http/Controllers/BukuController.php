<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function userBacaBuku()
    {
        $bukus = Buku::all();
        return view('user_bacabuku', compact('bukus'));
    }



    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'jenis_buku' => 'nullable|string|max:100',
            'jumlah_tersedia' => 'nullable|numeric',
            'cover' => 'nullable|image|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->penerbit = $request->penerbit;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->stok = $request->stok;
        $buku->isbn = $request->isbn;
        $buku->deskripsi = $request->deskripsi;
        $buku->sinopsis = $request->sinopsis;
        $buku->jenis_buku = $request->jenis_buku;
        $buku->jumlah_tersedia = $request->jumlah_tersedia ?? $request->stok;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('cover', 'public');
            $buku->cover = $coverPath;
        }

        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('pdf'), $filename);
            $buku->file_pdf = 'pdf/' . $filename;
        }
        $buku->save();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Buku $buku)
    {
        //
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'isbn' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'sinopsis' => 'nullable|string',
            'jenis_buku' => 'nullable|string|max:100',
            'jumlah_tersedia' => 'nullable|numeric',
            'cover' => 'nullable|image|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:10000',
        ]);

        $buku = Buku::findOrFail($id);

        if ($request->hasFile('cover')) {
            if ($buku->cover && file_exists(storage_path('app/public/' . $buku->cover))) {
                unlink(storage_path('app/public/' . $buku->cover));
            }
            $buku->cover = $request->file('cover')->store('cover', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            if ($buku->file_pdf && file_exists(storage_path('app/public/' . $buku->file_pdf))) {
                unlink(storage_path('app/public/' . $buku->file_pdf));
            }
            $buku->file_pdf = $request->file('file_pdf')->store('pdf', 'public');
        }

        $buku->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'sinopsis' => $request->sinopsis,
            'jenis_buku' => $request->jenis_buku,
            'jumlah_tersedia' => $request->jumlah_tersedia ?? $request->stok,
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }

    public function userDaftarBuku()
{
    $bukus = Buku::all();
    return view('user_daftarbuku', compact('bukus'));
}

}