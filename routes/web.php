<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PeminjamanUserController;
use App\Http\Controllers\BukuDigitalController;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();
Route::resource('buku', BukuController::class);

Route::middleware(['auth.message'])->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
    Route::post('/anggota/import', [AnggotaController::class, 'importExcel'])->name('anggota.import');
    Route::resource('peminjaman', PeminjamanController::class);

    Route::get('/tentang', function () { 
        return view('tentang'); 
    });

    Route::get('/buku_digital', [BukuDigitalController::class, 'index'])
        ->name('buku_digital.index');
    Route::get('/peminjaman_user', [PeminjamanUserController::class, 'index'])
        ->name('peminjaman_user.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('peminjaman_user', PeminjamanUserController::class);
    Route::resource('buku_digital', BukuDigitalController::class);
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/buku', [BukuController::class, 'userBacaBuku'])
        ->name('user.baca.buku');
    Route::get('/user/daftar-buku', [BukuController::class, 'userDaftarBuku'])
        ->name('user.daftar.buku');
});