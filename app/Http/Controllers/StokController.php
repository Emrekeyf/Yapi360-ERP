<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\Urun;
use App\Models\Depo;
use App\Models\Cari;
use App\Services\StokService;
use Illuminate\Http\Request;

class StokController extends Controller
{
    protected StokService $stokService;

    public function __construct(StokService $stokService)
    {
        $this->stokService = $stokService;
    }

    public function index()
    {
        $stoklar = Stok::all();
        $urunler = Urun::all();
        $depolar = Depo::all();
        $cariler = Cari::all();

        return view('stok.index', compact(
            'stoklar',
            'urunler',
            'depolar',
            'cariler'
        ));
    }

    public function giris(Request $request)
    {
        $veriler = $request->validate([
            'urun_id' => 'required|exists:uruns,id',
            'depo_id' => 'required|exists:depos,id',
            'cari_id' => 'nullable|exists:caris,id',
            'miktar' => 'required|numeric|min:0.001',
            'birim_fiyat' => 'required|numeric|min:0',
            'aciklama' => 'nullable|string|max:255',
        ]);

        $this->stokService->giris(
            urunId: $veriler['urun_id'],
            depoId: $veriler['depo_id'],
            miktar: $veriler['miktar'],
            cariId: $veriler['cari_id'] ?? null,
            birimFiyat: $veriler['birim_fiyat'],
            aciklama: $veriler['aciklama'] ?? ''
        );

        return back()->with(
            'success',
            'Stok girişi başarıyla tamamlandı.'
        );
    }

    public function cikis(Request $request)
    {
        $veriler = $request->validate([
            'urun_id' => 'required|exists:uruns,id',
            'depo_id' => 'required|exists:depos,id',
            'cari_id' => 'nullable|exists:caris,id',
            'miktar' => 'required|numeric|min:0.001',
            'birim_fiyat' => 'required|numeric|min:0',
            'aciklama' => 'nullable|string|max:255',
        ]);

        try {
            $this->stokService->cikis(
                urunId: $veriler['urun_id'],
                depoId: $veriler['depo_id'],
                miktar: $veriler['miktar'],
                cariId: $veriler['cari_id'] ?? null,
                birimFiyat: $veriler['birim_fiyat'],
                aciklama: $veriler['aciklama'] ?? ''
            );
        } catch (\RuntimeException $e) {
            if ($e->getMessage() !== 'Yetersiz stok miktari.') {
                throw $e;
            }

            return back()
                ->withErrors(['miktar' => 'Yetersiz stok miktarı.'])
                ->withInput();
        }

        return back()->with(
            'success',
            'Stok çıkışı başarıyla tamamlandı.'
        );
    }

    public function transfer(Request $request)
    {
        $veriler = $request->validate([
            'urun_id' => 'required|exists:uruns,id',
            'depo_id' => 'required|exists:depos,id',
            'hedef_depo_id' => 'required|exists:depos,id|different:depo_id',
            'miktar' => 'required|numeric|min:0.001',
            'aciklama' => 'nullable|string|max:255',
        ]);

        try {
            $this->stokService->transfer(
                urunId: $veriler['urun_id'],
                depoId: $veriler['depo_id'],
                hedefDepoId: $veriler['hedef_depo_id'],
                miktar: $veriler['miktar'],
                aciklama: $veriler['aciklama'] ?? ''
            );
        } catch (\RuntimeException $e) {
            if ($e->getMessage() !== 'Yetersiz stok miktari.') {
                throw $e;
            }

            return back()
                ->withErrors(['miktar' => 'Yetersiz stok miktarı.'])
                ->withInput();
        }

        return back()->with(
            'success',
            'Depolar arası transfer başarıyla tamamlandı.'
        );
    }
}
