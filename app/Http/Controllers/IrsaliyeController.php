<?php

namespace App\Http\Controllers;

use App\Models\Irsaliye;
use App\Models\IrsaliyeKalemi;
use App\Models\Siparis;
use App\Models\SiparisKalemi;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IrsaliyeController extends Controller
{
    public function index()
    {
        $irsaliyeler = Irsaliye::with(['siparis', 'cari', 'depo'])
            ->latest('id')
            ->paginate(20);

        return view('irsaliye.index', compact('irsaliyeler'));
    }

    public function create(Siparis $sipari)
    {
        if (!in_array($sipari->durum, ['onaylandi', 'kismi_teslim'], true)) {
            return back()->withErrors([
                'siparis' => 'İrsaliye oluşturmak için sipariş önce onaylanmalıdır.',
            ]);
        }

        $sipari->load(['cari', 'depo', 'kalemler.urun']);

        foreach ($sipari->kalemler as $kalem) {
            $teslimEdilen = IrsaliyeKalemi::where(
                'siparis_kalemi_id',
                $kalem->id
            )->whereHas('irsaliye', function ($query) {
                $query->where('durum', 'kesinlesti');
            })->sum('miktar');

            $kalem->teslim_edilen = (float) $teslimEdilen;
            $kalem->kalan_miktar = max(
                0,
                (float) $kalem->miktar - (float) $teslimEdilen
            );
        }

        return view('irsaliye.create', compact('sipari'));
    }

    public function store(Request $request, Siparis $sipari)
    {
        $validated = $request->validate([
            'irsaliye_tarihi' => ['required', 'date'],
            'aciklama' => ['nullable', 'string', 'max:5000'],
            'miktarlar' => ['required', 'array', 'min:1'],
            'miktarlar.*' => ['required', 'numeric', 'min:0'],
        ]);

        $irsaliye = DB::transaction(function () use ($validated, $sipari) {
            $siparis = Siparis::whereKey($sipari->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($siparis->durum, ['onaylandi', 'kismi_teslim'], true)) {
                throw ValidationException::withMessages([
                    'siparis' => 'Sipariş onaylı olmadığı için irsaliye oluşturulamaz.',
                ]);
            }

            $siparis->load('kalemler.urun');

            $secilenKalemler = [];

            foreach ($siparis->kalemler as $kalem) {
                $miktar = (float) ($validated['miktarlar'][$kalem->id] ?? 0);

                if ($miktar < 0) {
                    throw ValidationException::withMessages([
                        'miktarlar' => 'Teslimat miktarı negatif olamaz.',
                    ]);
                }

                if ($miktar == 0) {
                    continue;
                }

                $teslimEdilen = (float) IrsaliyeKalemi::where(
                    'siparis_kalemi_id',
                    $kalem->id
                )->whereHas('irsaliye', function ($query) {
                    $query->where('durum', 'kesinlesti');
                })->sum('miktar');

                $kalan = round((float) $kalem->miktar - $teslimEdilen, 3);

                if (round($miktar, 3) > $kalan) {
                    throw ValidationException::withMessages([
                        'miktarlar.' . $kalem->id =>
                            $kalem->urun->urun_adi .
                            ' için kalan teslimat miktarı ' . $kalan . ' adettir.',
                    ]);
                }

                if (round($miktar, 3) != $miktar) {
                    throw ValidationException::withMessages([
                        'miktarlar.' . $kalem->id =>
                            'Teslimat miktarı en fazla üç ondalık basamak içerebilir.',
                    ]);
                }

                $secilenKalemler[] = [
                    'kalem' => $kalem,
                    'miktar' => $miktar,
                ];
            }

            if (empty($secilenKalemler)) {
                throw ValidationException::withMessages([
                    'miktarlar' => 'En az bir ürün için teslimat miktarı girilmelidir.',
                ]);
            }

            $irsaliye = Irsaliye::create([
                'siparis_id' => $siparis->id,
                'cari_id' => $siparis->cari_id,
                'depo_id' => $siparis->depo_id,
                'irsaliye_no' => 'IRS-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'irsaliye_tarihi' => $validated['irsaliye_tarihi'],
                'durum' => 'taslak',
                'aciklama' => $validated['aciklama'] ?? null,
            ]);

            foreach ($secilenKalemler as $secilen) {
                $kalem = $secilen['kalem'];
                $miktar = $secilen['miktar'];

                $brutTutar = round($miktar * (float) $kalem->birim_fiyat, 2);
                $iskontoOrani = (float) $kalem->iskonto_orani;
                $iskontoTutari = round($brutTutar * $iskontoOrani / 100, 2);
                $netTutar = round($brutTutar - $iskontoTutari, 2);

                $kdvOrani = (float) $kalem->kdv_orani;
                $kdvTutari = round($netTutar * $kdvOrani / 100, 2);

                $irsaliye->kalemler()->create([
                    'siparis_kalemi_id' => $kalem->id,
                    'urun_id' => $kalem->urun_id,
                    'miktar' => $miktar,
                    'birim_fiyat' => $kalem->birim_fiyat,
                    'iskonto_orani' => $iskontoOrani,
                    'iskonto_tutari' => $iskontoTutari,
                    'kdv_orani' => $kdvOrani,
                    'kdv_tutari' => $kdvTutari,
                    'satir_toplami' => round($netTutar + $kdvTutari, 2),
                ]);
            }

            return $irsaliye;
        });

        return redirect()
            ->route('irsaliye.show', $irsaliye->id)
            ->with('success', 'İrsaliye taslak olarak oluşturuldu. Stok henüz düşülmedi.');
    }

    public function show(Irsaliye $irsaliye)
    {
        $irsaliye->load([
            'siparis',
            'cari',
            'depo',
            'kalemler.urun',
        ]);

        return view('irsaliye.show', compact('irsaliye'));
    }

    public function kesinlestir(int $id, StokService $stokService)
    {
        DB::transaction(function () use ($id, $stokService) {
            $irsaliye = Irsaliye::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($irsaliye->durum !== 'taslak') {
                throw ValidationException::withMessages([
                    'irsaliye' => 'Bu irsaliye daha önce kesinleştirilmiş veya işleme kapatılmış.',
                ]);
            }

            $siparis = Siparis::whereKey($irsaliye->siparis_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($siparis->durum, ['onaylandi', 'kismi_teslim'], true)) {
                throw ValidationException::withMessages([
                    'siparis' => 'Sipariş teslimat işlemine uygun değil.',
                ]);
            }

            $irsaliye->load('kalemler');

            foreach ($irsaliye->kalemler as $irsaliyeKalemi) {
                $siparisKalemi = SiparisKalemi::whereKey(
                    $irsaliyeKalemi->siparis_kalemi_id
                )->lockForUpdate()->firstOrFail();

                $oncekiTeslimat = (float) IrsaliyeKalemi::where(
                    'siparis_kalemi_id',
                    $siparisKalemi->id
                )->whereHas('irsaliye', function ($query) use ($irsaliye) {
                    $query->where('durum', 'kesinlesti')
                        ->where('id', '!=', $irsaliye->id);
                })->sum('miktar');

                if (
                    $oncekiTeslimat + (float) $irsaliyeKalemi->miktar >
                    (float) $siparisKalemi->miktar
                ) {
                    throw ValidationException::withMessages([
                        'miktar' => 'Sipariş miktarından fazla teslimat yapılamaz.',
                    ]);
                }

                $stokService->cikis(
                    urunId: (int) $irsaliyeKalemi->urun_id,
                    depoId: (int) $irsaliye->depo_id,
                    miktar: (float) $irsaliyeKalemi->miktar,
                    cariId: (int) $irsaliye->cari_id,
                    birimFiyat: (float) $irsaliyeKalemi->birim_fiyat,
                    aciklama: 'İrsaliye: ' . $irsaliye->irsaliye_no,
                    belgeNo: $irsaliye->irsaliye_no
                );
            }

            $irsaliye->update([
                'durum' => 'kesinlesti',
            ]);

            $siparis->load('kalemler');

            $tamamlandi = true;

            foreach ($siparis->kalemler as $siparisKalemi) {
                $teslimEdilen = (float) IrsaliyeKalemi::where(
                    'siparis_kalemi_id',
                    $siparisKalemi->id
                )->whereHas('irsaliye', function ($query) {
                    $query->where('durum', 'kesinlesti');
                })->sum('miktar');

                if ($teslimEdilen < (float) $siparisKalemi->miktar) {
                    $tamamlandi = false;
                    break;
                }
            }

            $siparis->update([
                'durum' => $tamamlandi ? 'teslim_edildi' : 'kismi_teslim',
            ]);
        });

        return redirect()
            ->route('irsaliye.show', $id)
            ->with('success', 'İrsaliye kesinleştirildi ve teslim edilen miktarlar stoktan düşüldü.');
    }
}
