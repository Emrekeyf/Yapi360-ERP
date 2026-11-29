<?php

namespace App\Services;

use App\Models\Stok;
use App\Models\StokHareketi;
use App\Models\Urun;
use App\Models\Depo;
use App\Models\Cari;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class StokService
{
    private function miktarKontrol(float $miktar): void
    {
        if (
            !is_finite($miktar) ||
            $miktar <= 0 ||
            round($miktar, 3) != $miktar
        ) {
            throw new InvalidArgumentException(
                'Gecersiz stok miktari.'
            );
        }
    }

    private function urunKontrol(int $urunId): void
    {
        $urun = Urun::whereKey($urunId)
            ->lockForUpdate()
            ->firstOrFail();

        if (!$urun->aktif) {
            throw ValidationException::withMessages([
                'urun_id' => 'Pasif ürünlerde stok işlemi yapılamaz.',
            ]);
        }
    }

    private function depoKontrol(array $depoIdleri): void
    {
        $depoIdleri = array_unique($depoIdleri);
        sort($depoIdleri);

        foreach ($depoIdleri as $depoId) {
            $depo = Depo::whereKey($depoId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$depo->aktif) {
                throw ValidationException::withMessages([
                    'depo_id' => 'Pasif depolarda stok işlemi yapılamaz.',
                ]);
            }
        }
    }

    private function cariKontrol(?int $cariId): void
    {
        if ($cariId === null) {
            return;
        }

        $cari = Cari::whereKey($cariId)
            ->lockForUpdate()
            ->firstOrFail();

        if (!$cari->aktif) {
            throw ValidationException::withMessages([
                'cari_id' => 'Pasif cari ile işlem yapılamaz.',
            ]);
        }
    }

    public function giris(
        int $urunId,
        int $depoId,
        float $miktar,
        ?int $cariId = null,
        ?float $birimFiyat = null,
        ?string $aciklama = null
    ): Stok {

        $this->miktarKontrol($miktar);

        return DB::transaction(function () use (
            $urunId,
            $depoId,
            $miktar,
            $cariId,
            $birimFiyat,
            $aciklama
        ) {
            $this->urunKontrol($urunId);
            $this->depoKontrol([$depoId]);
            $this->cariKontrol($cariId);

            $stok = Stok::firstOrCreate(
                [
                    'urun_id' => $urunId,
                    'depo_id' => $depoId,
                ],
                [
                    'miktar' => 0,
                ]
            );

            $stok->increment('miktar', $miktar);

            StokHareketi::create([
                'urun_id' => $urunId,
                'depo_id' => $depoId,
                'cari_id' => $cariId,
                'hareket_tipi' => 'giris',
                'miktar' => $miktar,
                'birim_fiyat' => $birimFiyat,
                'islem_tarihi' => now(),
                'aciklama' => $aciklama,
            ]);

            return $stok->fresh();
        });
    }

    public function cikis(
        int $urunId,
        int $depoId,
        float $miktar,
        ?int $cariId = null,
        ?float $birimFiyat = null,
        ?string $aciklama = null
    ): Stok {

        $this->miktarKontrol($miktar);

        return DB::transaction(function () use (
            $urunId,
            $depoId,
            $miktar,
            $cariId,
            $birimFiyat,
            $aciklama
        ) {
            $this->urunKontrol($urunId);
            $this->depoKontrol([$depoId]);
            $this->cariKontrol($cariId);

            $stok = Stok::where('urun_id', $urunId)
                ->where('depo_id', $depoId)
                ->lockForUpdate()
                ->first();

            if (!$stok || $stok->miktar < $miktar) {
                throw new \RuntimeException(
                    'Yetersiz stok miktari.'
                );
            }

            $stok->decrement('miktar', $miktar);

            StokHareketi::create([
                'urun_id' => $urunId,
                'depo_id' => $depoId,
                'cari_id' => $cariId,
                'hareket_tipi' => 'cikis',
                'miktar' => $miktar,
                'birim_fiyat' => $birimFiyat,
                'islem_tarihi' => now(),
                'aciklama' => $aciklama,
            ]);

            return $stok->fresh();
        });
    }

    public function transfer(
        int $urunId,
        int $depoId,
        int $hedefDepoId,
        float $miktar,
        ?string $aciklama = null
    ): array {

        $this->miktarKontrol($miktar);

        if ($depoId === $hedefDepoId) {
            throw new InvalidArgumentException(
                'Kaynak ve hedef depo ayni olamaz.'
            );
        }

        return DB::transaction(function () use (
            $urunId,
            $depoId,
            $hedefDepoId,
            $miktar,
            $aciklama
        ) {
            $this->urunKontrol($urunId);
            $this->depoKontrol([$depoId, $hedefDepoId]);

            $kaynakStok = Stok::where('urun_id', $urunId)
                ->where('depo_id', $depoId)
                ->lockForUpdate()
                ->first();

            if (!$kaynakStok || $kaynakStok->miktar < $miktar) {
                throw new \RuntimeException(
                    'Yetersiz stok miktari.'
                );
            }

            $hedefStok = Stok::firstOrCreate(
                [
                    'urun_id' => $urunId,
                    'depo_id' => $hedefDepoId,
                ],
                [
                    'miktar' => 0,
                ]
            );

            $kaynakStok->decrement('miktar', $miktar);
            $hedefStok->increment('miktar', $miktar);

            StokHareketi::create([
                'urun_id' => $urunId,
                'depo_id' => $depoId,
                'hedef_depo_id' => $hedefDepoId,
                'cari_id' => null,
                'hareket_tipi' => 'transfer',
                'miktar' => $miktar,
                'birim_fiyat' => 0,
                'islem_tarihi' => now(),
                'aciklama' => $aciklama,
            ]);

            return [
                'kaynak_stok' => $kaynakStok->fresh(),
                'hedef_stok' => $hedefStok->fresh(),
            ];
        });
    }
}