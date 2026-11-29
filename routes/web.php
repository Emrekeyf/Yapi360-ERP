<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StokController;
use App\Http\Controllers\StokHareketiController;
use App\Http\Controllers\UrunController;
use App\Http\Controllers\DepoController;
use App\Http\Controllers\CariController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\ExcelDisAktarimController;

Route::get('/', function () {
    return view('welcome');
});

// STOK
Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
Route::post('/stok/giris', [StokController::class, 'giris'])->name('stok.giris');
Route::post('/stok/cikis', [StokController::class, 'cikis'])->name('stok.cikis');
Route::post('/stok/transfer', [StokController::class, 'transfer'])->name('stok.transfer');
Route::get('/stok/hareketler', [StokHareketiController::class, 'index'])->name('stok.hareketler');

// URUNLER
Route::get('/urunler', [UrunController::class, 'index'])->name('urun.index');
Route::get('/urunler/yeni', [UrunController::class, 'create'])->name('urun.create');
Route::post('/urunler', [UrunController::class, 'store'])->name('urun.store');
Route::get('/urunler/{urun}/duzenle', [UrunController::class, 'edit'])->whereNumber('urun')->name('urun.edit');
Route::put('/urunler/{urun}', [UrunController::class, 'update'])->whereNumber('urun')->name('urun.update');
Route::get('/urunler/{urun}', [UrunController::class, 'show'])->whereNumber('urun')->name('urun.show');

// DEPOLAR
Route::get('/depolar', [DepoController::class, 'index'])->name('depo.index');
Route::get('/depolar/yeni', [DepoController::class, 'create'])->name('depo.create');
Route::post('/depolar', [DepoController::class, 'store'])->name('depo.store');
Route::get('/depolar/{depo}/duzenle', [DepoController::class, 'edit'])->whereNumber('depo')->name('depo.edit');
Route::put('/depolar/{depo}', [DepoController::class, 'update'])->whereNumber('depo')->name('depo.update');
Route::get('/depolar/{depo}', [DepoController::class, 'show'])->whereNumber('depo')->name('depo.show');

// CARILER
Route::get('/cariler', [CariController::class, 'index'])->name('cari.index');
Route::get('/cariler/yeni', [CariController::class, 'create'])->name('cari.create');
Route::post('/cariler', [CariController::class, 'store'])->name('cari.store');
Route::get('/cariler/{cari}/duzenle', [CariController::class, 'edit'])->whereNumber('cari')->name('cari.edit');
Route::put('/cariler/{cari}', [CariController::class, 'update'])->whereNumber('cari')->name('cari.update');
Route::get('/cariler/{cari}', [CariController::class, 'show'])->whereNumber('cari')->name('cari.show');

// EXCEL ICE AKTARMA
Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
Route::post('/excel/onizleme', [ExcelController::class, 'onizleme'])->name('excel.onizleme');
Route::post('/excel/aktar', [ExcelController::class, 'aktar'])->name('excel.aktar');

// EXCEL DISA AKTARMA
Route::get('/excel/indir/{tur}', [ExcelDisAktarimController::class, 'indir'])
    ->whereIn('tur', [
        'tumu',
        'urunler',
        'cariler',
        'depolar',
        'stoklar',
        'hareketler'
    ])
    ->name('excel.indir');