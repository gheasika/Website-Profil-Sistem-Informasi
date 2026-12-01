<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\KatabijakController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\PropinsiController;
use App\Http\Controllers\EloController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DbController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BldController;
use App\Http\Controllers\AnggotaController;

Route::get('webKu/', function () {
    return 'Halo Apa Kabar............?';
});

//route/web.php
$logic = function()
{
    return 'STMIK AKAKOM Yogyakarta..........!';
};
Route::get('webKu1', $logic);

// Latihan Modul 3
Route::get('/buku/create', [EloController::class, 'create']);
Route::post('/buku/store', [EloController::class, 'store']);

//Latihan 5 mod 6
//lat 5 mod 6
Route::get('/buku/tambah', [EloController::class, 'tambahBuku']);
Route::get('/buku/{judul?}', function($judul = null)
{
  if ($judul == null)
        return 'Buku tak berjudul.';

    return "Buku <b>{$judul}</b> adalah termasuk buku komputer.";
});
Route::get('/pepatah', function()
{
    return View::make('pepatah');
});
Route::get('kata-bijak/kata',[KatabijakController::class,'kata']);
Route::get('kata-bijak/pepatah', 'App\Http\Controllers\KatabijakController@kataPepatah')
        ->name('kata-bijak.pepatah');
#Latihan 1
Route::get('/cinta', function()
{
    return "Orang menamakan cinta sebagai sesuatu hal yang imajiner. 
    Nyatanya, hal imajiner ini justru membawa Anda kepada kehidupan yang baik. 
    Dengan cinta, Anda bisa merasakan simpati dan empati, dan membuat hidup bahagia.
    Hidup bersama cinta dipandu dengan ilmu pengetahuan akan membuat hidup Anda seimbang.";
});
#Latihan2
Route::get('/coba', function()
{
    return View::make('coba');
});

#Latihan 3
Route::get('/tabel/{n}', function($n)
{
    $jumlah = 0;

    for ($i = 1; $i <= $n; $i++) {
        $jumlah += $i;
        echo $i . " = " . $jumlah . "<br>";
    }
});
#Latihan 4
Route::get('/nilai/{nilai}', function($nilai)
{
    return $nilai * $nilai;
});
#TUGAS
Route::get('/data', function()
{
    return 'Ini adalah GET';
});

Route::post('/data', function()
{
    return 'Ini adalah POST';
});

Route::put('/data', function()
{
    return 'Ini adalah PUT';
});

Route::delete('/data', function()
{
    return 'Ini adalah DELETE';
});

//Teori Teknologi Framework
// Halaman utama
Route::get('/', function () {
    return redirect()->route('admin.mahasiswa.index');
});

// Route Data Mahasiswa
Route::prefix('admin')->name('admin.')->group(function () {

    // Menampilkan daftar mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    // Menampilkan form tambah mahasiswa
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])
        ->name('mahasiswa.create');

    // Menyimpan data mahasiswa baru
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    // Menampilkan form edit mahasiswa
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');

    // Memperbarui data mahasiswa
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    // Menghapus data mahasiswa
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

    // Menampilkan detail mahasiswa
    Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show'])
        ->name('mahasiswa.show');
});
    // Teknologi Framework
    Route::prefix('perpus')->name('perpus.')->group(function () {
    Route::get('/', [PerpusController::class, 'index'])
        ->name('index');

    Route::get('/pinjam', [PerpusController::class, 'formPinjam'])
        ->name('pinjam.form');

    Route::post('/pinjam', [PerpusController::class, 'pinjam'])
        ->name('pinjam.store');

    Route::get('/{id}', [PerpusController::class, 'detail'])
        ->whereNumber('id')
        ->name('detail');

});
//Praktik 4
Route::resource('propinsi', PropinsiController::class);
//

Route::get('/', function () {
    return redirect()->route('propinsi.index');
});

// Route Resource untuk Propinsi dan Kota
Route::resource('propinsi', PropinsiController::class);
Route::resource('kota', KotaController::class);

//Teknologi Framework
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

//Praktikum5
Route::get('/elo/baca-all',[EloController::class, 'bacaAll']);
//
Route::get('/elo/baca-all-relasi',[EloController::class, 'bacaAllRelasi']);
//
Route::get('/elo/tambah-data', [EloController::class, 'tambahData']);
Route::get('/elo/baca-buku', [EloController::class, 'bacaBuku']);
Route::get('/elo/buku-get', [EloController::class, 'bacaBukuGet']);
Route::get('/elo/buku-all', [EloController::class, 'bacaBukuAll']);
Route::get('/elo/informasi-buku', [EloController::class, 'informasiBuku']);
Route::get('/elo/buku-graha-ilmu', [EloController::class, 'bukuGrahaIlmu']);

//Tugas
Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog.index');

Route::post('/katalog', [KatalogController::class, 'store'])
    ->name('katalog.store');

Route::get('/informasi-buku', [
    \App\Http\Controllers\KatalogController::class,
    'informasi'
])->name('katalog.informasi');

//Modul 6
Route::get('/elo/save', [EloController::class, 'eloSave']);


Route::get('/elo/update',[EloController::class, 'eloUpdate']);


Route::get('/elo/delete',[EloController::class, 'eloDelete']);

//Latihan 4 mod 6

Route::get('/penerbit/tambah', [EloController::class, 'tambahPenerbit']);


//lat 5 mod 6

Route::get('/buku/tambah', [EloController::class, 'tambahBuku']);

//Modul7
Route::get('db/baca-db1',[DbController::class,'bacaDb1']);
Route::get('/db/baca-db2', [DbController::class, 'bacaDb2']);
Route::get('db/baca-db3',[DbController::class,'bacaDb3']);
Route::get('db/insert-data',[DbController::class,'insertData']);
Route::get('db/update-data',[DbController::class,'updateData']);
Route::get('db/delete-data',[DbController::class,'deleteData']);
Route::get('/db/latihan-crud-buku', [DbController::class, 'latihanCrudBuku']);
Route::get('/db/join-buku-penerbit', [DbController::class, 'joinBukuPenerbit']);

//Tugas Mod7
Route::get('/penjualan', [PenjualanController::class, 'index'])
    ->name('penjualan.index');

Route::post('/penjualan', [PenjualanController::class, 'store'])
    ->name('penjualan.store');
    
//Praktik 8
Route::get('bld/haloAkakom',[BldController::class,'haloAkakom']);

Route::get('bld/loopFor',[BldController::class,'loopFor']);

Route::get('bld/bacaTabel',[BldController::class,'bacaTabel']);

Route::get('bld/daftarBarang',[BldController::class,'daftarBarang']);

Route::get('bld/CetakNota', [BldController::class, 'CetakNota']);
Route::get('/bld/bacaTabel1', [BldController::class, 'bacaTabel1']);

Route::resource('anggota', AnggotaController::class);

// Website Profil Program Studi Sistem Informasi
Route::get('/beranda', function () {
    return view('beranda');
})->name('profil.beranda');