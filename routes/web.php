<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StokController;
use App\Http\Controllers\StokHareketiController;
use App\Http\Controllers\UrunController;
use App\Http\Controllers\DepoController;
use App\Http\Controllers\CariController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\SiparisController;
use App\Http\Controllers\IrsaliyeController;
use App\Http\Controllers\FaturaController;
use App\Http\Controllers\TahsilatController;
use App\Http\Controllers\CekController;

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

// SIPARISLER
Route::get('/siparisler', [SiparisController::class, 'index'])->name('siparis.index');
Route::get('/siparisler/yeni', [SiparisController::class, 'create'])->name('siparis.create');
Route::post('/siparisler', [SiparisController::class, 'store'])->name('siparis.store');

Route::post('/siparisler/{id}/onayla', [SiparisController::class, 'onayla'])
    ->whereNumber('id')
    ->name('siparis.onayla');

Route::get('/siparisler/{sipari}/irsaliye/yeni', [IrsaliyeController::class, 'create'])
    ->whereNumber('sipari')
    ->name('irsaliye.create');

Route::post('/siparisler/{sipari}/irsaliye', [IrsaliyeController::class, 'store'])
    ->whereNumber('sipari')
    ->name('irsaliye.store');

Route::get('/siparisler/{sipari}', [SiparisController::class, 'show'])
    ->whereNumber('sipari')
    ->name('siparis.show');

// IRSALIYELER
Route::get('/irsaliyeler', [IrsaliyeController::class, 'index'])
    ->name('irsaliye.index');

Route::get('/irsaliyeler/{irsaliye}', [IrsaliyeController::class, 'show'])
    ->whereNumber('irsaliye')
    ->name('irsaliye.show');

Route::post('/irsaliyeler/{id}/kesinlestir', [IrsaliyeController::class, 'kesinlestir'])
    ->whereNumber('id')
    ->name('irsaliye.kesinlestir');

// FATURALAR
Route::get('/faturalar', [FaturaController::class, 'index'])
    ->name('fatura.index');

Route::get('/faturalar/{fatura}', [FaturaController::class, 'show'])
    ->whereNumber('fatura')
    ->name('fatura.show');

Route::get('/irsaliyeler/{irsaliye}/fatura/yeni', [FaturaController::class, 'olusturForm'])
    ->whereNumber('irsaliye')
    ->name('fatura.create');

Route::post('/irsaliyeler/{irsaliye}/fatura', [FaturaController::class, 'store'])
    ->whereNumber('irsaliye')
    ->name('fatura.store');

// TAHSILATLAR
Route::get('/tahsilatlar', [TahsilatController::class, 'index'])
    ->name('tahsilat.index');

Route::get('/tahsilatlar/yeni', [TahsilatController::class, 'create'])
    ->name('tahsilat.create');

Route::post('/tahsilatlar', [TahsilatController::class, 'store'])
    ->name('tahsilat.store');

Route::get('/tahsilatlar/{tahsilat}', [TahsilatController::class, 'show'])
    ->whereNumber('tahsilat')
    ->name('tahsilat.show');
// CEK PORTFOYU
Route::get('/cekler', [CekController::class, 'index'])
    ->name('cek.index');

Route::get('/cekler/{cek}', [CekController::class, 'show'])
    ->whereNumber('cek')
    ->name('cek.show');
Route::post('/cekler/{cek}/tahsil-et', [CekController::class, 'tahsilEt'])
    ->whereNumber('cek')
    ->name('cek.tahsil-et');

Route::post('/cekler/{cek}/karsiliksiz', [CekController::class, 'karsiliksiz'])
    ->whereNumber('cek')
    ->name('cek.karsiliksiz');

// EXCEL
Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
Route::post('/excel/onizleme', [ExcelController::class, 'onizleme'])->name('excel.onizleme');
Route::post('/excel/aktar', [ExcelController::class, 'aktar'])->name('excel.aktar');
Route::get('/excel/indir', [ExcelController::class, 'indir'])->name('excel.indir');
