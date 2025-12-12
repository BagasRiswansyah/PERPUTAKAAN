<?php

namespace App\Http\Controllers;

use App\Models\BukuDigital;
use Illuminate\Http\Request;

class BukuDigitalController extends Controller
{
    public function index()
    {
        $data = BukuDigital::all();
        return view('buku_digital.index', compact('data'));
    }

    public function create()
    {
        return view('buku_digital.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'file_pdf' => 'required|mimes:pdf|max:50000',
            'deskripsi' => 'nullable|string',
        ]);

        $fileName = time().'_'.$request->file_pdf->getClientOriginalName();
        $request->file_pdf->move(public_path('pdf'), $fileName);

        BukuDigital::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'file_pdf' => 'pdf/'.$fileName, // simpan path relatif ke public
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('buku_digital.index')->with('success', 'Buku digital berhasil ditambahkan!');
    }

    public function show(BukuDigital $buku_digital)
    {
        return view('buku_digital.read', compact('buku_digital'));
    }

    public function edit(BukuDigital $buku_digital)
    {
        return view('buku_digital.edit', compact('buku_digital'));
    }

    public function update(Request $request, BukuDigital $buku_digital)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:255',
            'file_pdf' => 'nullable|mimes:pdf|max:50000',
            'deskripsi' => 'nullable|string',
        ]);

        // jika ada file baru, hapus file lama dan upload yang baru
        if ($request->hasFile('file_pdf')) {
            // hapus file lama jika ada
            if ($buku_digital->file_pdf && file_exists(public_path($buku_digital->file_pdf))) {
                @unlink(public_path($buku_digital->file_pdf));
            }

            $fileName = time().'_'.$request->file_pdf->getClientOriginalName();
            $request->file_pdf->move(public_path('pdf'), $fileName);
            $buku_digital->file_pdf = 'pdf/'.$fileName;
        }

        $buku_digital->judul = $request->judul;
        $buku_digital->penulis = $request->penulis;
        $buku_digital->deskripsi = $request->deskripsi;
        $buku_digital->save();

        return redirect()->route('buku_digital.index')->with('success', 'Buku digital berhasil diperbarui!');
    }

    public function destroy(BukuDigital $buku_digital)
    {
        // hapus file pdf jika ada
        if ($buku_digital->file_pdf && file_exists(public_path($buku_digital->file_pdf))) {
            @unlink(public_path($buku_digital->file_pdf));
        }

        $buku_digital->delete();

        return redirect()->route('buku_digital.index')->with('success', 'Buku digital berhasil dihapus!');
    }
}
