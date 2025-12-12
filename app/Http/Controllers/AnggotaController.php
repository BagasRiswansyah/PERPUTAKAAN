<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AnggotaImport; 

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::all();
        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_anggota' => 'required|unique:anggotas,nomor_anggota',
            'nama' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:20',
            'kelas' => 'nullable|string|max:50',
            'email' => 'required|email|unique:anggotas,email',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:15',
            'status_keanggotaan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto
        $filename = null;
        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/foto_anggota', $filename);
        }

        Anggota::create([
            'nomor_anggota' => $request->nomor_anggota,
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'kelas' => $request->kelas,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'status_keanggotaan' => $request->status_keanggotaan,
            'foto' => $filename ?? null,
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'nomor_anggota' => 'required|unique:anggotas,nomor_anggota,' . $anggota->id,
            'nama' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:20',
            'kelas' => 'nullable|string|max:50',
            'email' => 'required|email|unique:anggotas,email,' . $anggota->id,
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:15',
            'status_keanggotaan' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        // Upload foto jika ada file baru
        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/foto_anggota', $filename);
            $anggota->foto = $filename;
        }

        $anggota->update($request->except('foto') + ['foto' => $anggota->foto]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->foto && file_exists(storage_path('app/public/foto_anggota/'.$anggota->foto))) {
            unlink(storage_path('app/public/foto_anggota/'.$anggota->foto));
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus!');
    }
    public function importExcel(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    Excel::import(new AnggotaImport, $request->file('file'));

    return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diimport!');
}
}