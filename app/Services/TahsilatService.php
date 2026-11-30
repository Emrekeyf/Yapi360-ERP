<?php

namespace App\Services;

use App\Models\CariHareketi;
use App\Models\Cek;
use App\Models\Fatura;
use App\Models\Tahsilat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TahsilatService
{
    public function olustur(
        int $cariId,
        ?int $faturaId,
        string $tarih,
        float $tutar,
        string $paraBirimi,
        string $yontem,
        ?string $banka = null,
        ?string $referansNo = null,
        ?string $aciklama = null,
        ?string $cekNo = null,
        ?string $cekVadeTarihi = null
    ): Tahsilat {
        return DB::transaction(function () use (
            $cariId,
            $faturaId,
            $tarih,
            $tutar,
            $paraBirimi,
            $yontem,
            $banka,
            $referansNo,
            $aciklama,
            $cekNo,
            $cekVadeTarihi
        ) {
            if (!is_finite($tutar) || $tutar <= 0) {
                throw ValidationException::withMessages([
                    'tutar' => 'Tahsilat tutarı sıfırdan büyük ve geçerli olmalıdır.',
                ]);
            }

            $tutar = round($tutar, 2);
            $paraBirimi = strtoupper($paraBirimi);

            if (!preg_match('/^[A-Z]{3}$/', $paraBirimi)) {
                throw ValidationException::withMessages([
                    'para_birimi' => 'Geçersiz para birimi.',
                ]);
            }

            $yontemler = [
                'nakit',
                'havale',
                'eft',
                'kredi_karti',
                'cek',
            ];

            if (!in_array($yontem, $yontemler, true)) {
                throw ValidationException::withMessages([
                    'yontem' => 'Geçersiz tahsilat yöntemi.',
                ]);
            }

            $cekMi = $yontem === 'cek';

            if ($cekMi && (blank($cekNo) || blank($cekVadeTarihi))) {
                throw ValidationException::withMessages([
                    'cek_no' => 'Çek numarası ve vade tarihi zorunludur.',
                ]);
            }

            $cari = \App\Models\Cari::whereKey($cariId)
                ->lockForUpdate()
                ->firstOrFail();

            $fatura = null;

            if ($faturaId !== null) {
                $fatura = Fatura::whereKey($faturaId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $fatura->cari_id !== $cariId) {
                    throw ValidationException::withMessages([
                        'fatura_id' => 'Fatura seçilen müşteriye ait değil.',
                    ]);
                }

                if ($fatura->durum === 'iptal') {
                    throw ValidationException::withMessages([
                        'fatura_id' => 'İptal edilmiş faturaya tahsilat yapılamaz.',
                    ]);
                }

                if ($fatura->para_birimi !== $paraBirimi) {
                    throw ValidationException::withMessages([
                        'para_birimi' => 'Tahsilat para birimi fatura para birimiyle aynı olmalıdır.',
                    ]);
                }

                $oncekiTahsilatlar = (float) Tahsilat::where('fatura_id', $fatura->id)
                    ->where('durum', 'tamamlandi')
                    ->sum('tutar');

                $kalanBorc = round(
                    (float) $fatura->genel_toplam - $oncekiTahsilatlar,
                    2
                );

                if ($kalanBorc <= 0 || $tutar > $kalanBorc) {
                    throw ValidationException::withMessages([
                        'tutar' => 'Tahsilat tutarı faturanın kalan borcundan fazla olamaz.',
                    ]);
                }
            }

            $tahsilatNo = 'TAH-' . now()->format('YmdHis')
                . '-' . random_int(100, 999);

            $tahsilat = Tahsilat::create([
                'cari_id' => $cariId,
                'fatura_id' => $faturaId,
                'tahsilat_no' => $tahsilatNo,
                'tarih' => $tarih,
                'tutar' => $tutar,
                'para_birimi' => $paraBirimi,
                'yontem' => $yontem,
                'banka' => $banka,
                'referans_no' => $referansNo,
                'durum' => $cekMi ? 'beklemede' : 'tamamlandi',
                'aciklama' => $aciklama,
            ]);

            if ($cekMi) {
                Cek::create([
                    'tahsilat_id' => $tahsilat->id,
                    'cek_no' => $cekNo,
                    'banka' => $banka,
                    'vade_tarihi' => $cekVadeTarihi,
                    'tutar' => $tutar,
                    'durum' => 'portfoyde',
                ]);
            } else {
                CariHareketi::create([
                    'cari_id' => $cariId,
                    'fatura_id' => $faturaId,
                    'tahsilat_id' => $tahsilat->id,
                    'tarih' => $tarih,
                    'belge_tipi' => 'tahsilat',
                    'belge_id' => $tahsilat->id,
                    'belge_no' => $tahsilatNo,
                    'aciklama' => 'Tahsilat alacak kaydı',
                    'borc' => 0,
                    'alacak' => $tutar,
                    'para_birimi' => $paraBirimi,
                ]);
            }

            if ($fatura !== null && !$cekMi) {
                $toplamTahsilat = (float) Tahsilat::where('fatura_id', $fatura->id)
                    ->where('durum', 'tamamlandi')
                    ->sum('tutar');

                $fatura->durum = $toplamTahsilat >= (float) $fatura->genel_toplam
                    ? 'odendi'
                    : 'kismi_odendi';

                $fatura->save();
            }

            return $tahsilat->load(['cari', 'fatura', 'cek']);
        });
    }
}
