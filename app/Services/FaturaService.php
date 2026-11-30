<?php

namespace App\Services;

use App\Models\Fatura;
use App\Models\Irsaliye;
use App\Models\CariHareketi;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FaturaService
{
    public function olustur(
        int $irsaliyeId,
        string $faturaTarihi,
        ?string $vadeTarihi = null,
        ?string $aciklama = null
    ): Fatura {
        return DB::transaction(function () use (
            $irsaliyeId,
            $faturaTarihi,
            $vadeTarihi,
            $aciklama
        ) {
            $irsaliye = Irsaliye::with([
                'kalemler.urun',
                'cari',
                'siparis'
            ])
                ->whereKey($irsaliyeId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($irsaliye->durum !== 'kesinlesti') {
                throw ValidationException::withMessages([
                    'irsaliye' => 'Yalnızca kesinleşmiş irsaliyeler faturalanabilir.',
                ]);
            }

            if (Fatura::where('irsaliye_id', $irsaliye->id)->exists()) {
                throw ValidationException::withMessages([
                    'irsaliye' => 'Bu irsaliye daha önce faturalanmış.',
                ]);
            }

            if ($irsaliye->kalemler->isEmpty()) {
                throw ValidationException::withMessages([
                    'irsaliye' => 'Faturalanacak irsaliye kalemi bulunamadı.',
                ]);
            }

            $paraBirimi = strtoupper(
                $irsaliye->siparis->para_birimi
                ?? $irsaliye->cari->doviz
                ?? 'TRY'
            );

            if (!preg_match('/^[A-Z]{3}$/', $paraBirimi)) {
                throw ValidationException::withMessages([
                    'irsaliye' => 'Siparişin para birimi geçersiz.',
                ]);
            }

            $araToplam = 0;
            $iskontoToplami = 0;
            $kdvToplami = 0;
            $genelToplam = 0;

            $kalemHesaplari = [];

            foreach ($irsaliye->kalemler as $kalem) {
                $miktar = (float) $kalem->miktar;
                $birimFiyat = (float) $kalem->birim_fiyat;
                $iskontoOrani = (float) $kalem->iskonto_orani;
                $kdvOrani = (float) $kalem->kdv_orani;

                if (
                    $miktar <= 0 ||
                    $birimFiyat < 0 ||
                    $iskontoOrani < 0 ||
                    $iskontoOrani > 100 ||
                    $kdvOrani < 0 ||
                    $kdvOrani > 100
                ) {
                    throw ValidationException::withMessages([
                        'irsaliye' => 'İrsaliye kalemlerinde geçersiz miktar, fiyat, iskonto veya KDV oranı var.',
                    ]);
                }

                $brut = round($miktar * $birimFiyat, 2);
                $iskonto = round($brut * $iskontoOrani / 100, 2);
                $net = round($brut - $iskonto, 2);
                $kdv = round($net * $kdvOrani / 100, 2);
                $satirToplami = round($net + $kdv, 2);

                $araToplam += $brut;
                $iskontoToplami += $iskonto;
                $kdvToplami += $kdv;
                $genelToplam += $satirToplami;

                $kalemHesaplari[] = [
                    'kaynak' => $kalem,
                    'miktar' => $miktar,
                    'birim_fiyat' => $birimFiyat,
                    'iskonto_orani' => $iskontoOrani,
                    'iskonto_tutari' => $iskonto,
                    'kdv_orani' => $kdvOrani,
                    'kdv_tutari' => $kdv,
                    'satir_toplami' => $satirToplami,
                ];
            }

            $araToplam = round($araToplam, 2);
            $iskontoToplami = round($iskontoToplami, 2);
            $kdvToplami = round($kdvToplami, 2);
            $genelToplam = round($genelToplam, 2);

            $faturaNo = 'FAT-' . now()->format('YmdHis') . '-' . random_int(100, 999);

            $fatura = Fatura::create([
                'irsaliye_id' => $irsaliye->id,
                'cari_id' => $irsaliye->cari_id,
                'fatura_no' => $faturaNo,
                'fatura_tarihi' => $faturaTarihi,
                'vade_tarihi' => $vadeTarihi,
                'durum' => 'acik',
                'para_birimi' => $paraBirimi,
                'ara_toplam' => $araToplam,
                'iskonto_tutari' => $iskontoToplami,
                'kdv_tutari' => $kdvToplami,
                'genel_toplam' => $genelToplam,
                'aciklama' => $aciklama,
            ]);

            foreach ($kalemHesaplari as $hesap) {
                $kaynak = $hesap['kaynak'];

                $fatura->kalemler()->create([
                    'irsaliye_kalemi_id' => $kaynak->id,
                    'urun_id' => $kaynak->urun_id,
                    'miktar' => $hesap['miktar'],
                    'birim_fiyat' => $hesap['birim_fiyat'],
                    'iskonto_orani' => $hesap['iskonto_orani'],
                    'iskonto_tutari' => $hesap['iskonto_tutari'],
                    'kdv_orani' => $hesap['kdv_orani'],
                    'kdv_tutari' => $hesap['kdv_tutari'],
                    'satir_toplami' => $hesap['satir_toplami'],
                ]);
            }

            CariHareketi::create([
                'cari_id' => $irsaliye->cari_id,
                'fatura_id' => $fatura->id,
                'tarih' => $faturaTarihi,
                'belge_tipi' => 'fatura',
                'belge_id' => $fatura->id,
                'belge_no' => $faturaNo,
                'aciklama' => 'Fatura borç kaydı',
                'borc' => $genelToplam,
                'alacak' => 0,
                'para_birimi' => $paraBirimi,
            ]);

            return $fatura->load(['kalemler', 'cari']);
        });
    }
}
