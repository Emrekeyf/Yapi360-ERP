<?php

namespace App\Http\Controllers;

use App\Models\CariHareketi;
use App\Models\Cek;
use App\Models\Fatura;
use App\Models\Tahsilat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CekController extends Controller
{
    public function index(): View
    {
        $cekler = Cek::with(['tahsilat.cari', 'tahsilat.fatura'])
            ->orderBy('vade_tarihi')
            ->paginate(20);

        return view('cek.index', compact('cekler'));
    }

    public function show(Cek $cek): View
    {
        $cek->load(['tahsilat.cari', 'tahsilat.fatura']);

        return view('cek.show', compact('cek'));
    }

    public function tahsilEt(Cek $cek)
    {
        DB::transaction(function () use ($cek) {

            $cek = Cek::whereKey($cek->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cek->durum !== 'portfoyde') {
                throw ValidationException::withMessages([
                    'cek' => 'Bu çek tahsil edilebilir durumda değil.',
                ]);
            }

            $tahsilat = Tahsilat::whereKey($cek->tahsilat_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tahsilat->durum !== 'beklemede') {
                throw ValidationException::withMessages([
                    'cek' => 'Tahsilat zaten işlenmiş.',
                ]);
            }

            $fatura = null;

            if ($tahsilat->fatura_id) {
                $fatura = Fatura::whereKey($tahsilat->fatura_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oncekiTahsilat = (float) Tahsilat::where('fatura_id', $fatura->id)
                    ->where('durum', 'tamamlandi')
                    ->sum('tutar');

                if (
                    round($oncekiTahsilat + (float) $tahsilat->tutar, 2)
                    > (float) $fatura->genel_toplam
                ) {
                    throw ValidationException::withMessages([
                        'cek' => 'Çek tutarı faturanın kalan borcunu aşamaz.',
                    ]);
                }
            }

            $tahsilat->durum = 'tamamlandi';
            $tahsilat->save();

            $cek->durum = 'tahsil_edildi';
            $cek->save();

            CariHareketi::create([
                'cari_id' => $tahsilat->cari_id,
                'fatura_id' => $tahsilat->fatura_id,
                'tahsilat_id' => $tahsilat->id,
                'tarih' => now()->toDateString(),
                'belge_tipi' => 'tahsilat',
                'belge_id' => $tahsilat->id,
                'belge_no' => $tahsilat->tahsilat_no,
                'aciklama' => 'Çek tahsil edildi',
                'borc' => 0,
                'alacak' => $tahsilat->tutar,
                'para_birimi' => $tahsilat->para_birimi,
            ]);

            if ($fatura) {
                $toplamTahsilat = (float) Tahsilat::where('fatura_id', $fatura->id)
                    ->where('durum', 'tamamlandi')
                    ->sum('tutar');

                $fatura->durum = $toplamTahsilat >= (float) $fatura->genel_toplam
                    ? 'odendi'
                    : 'kismi_odendi';

                $fatura->save();
            }
        });

        return redirect()
            ->route('cek.show', $cek->id)
            ->with('success', 'Çek tahsil edildi ve cari hareket kaydı oluşturuldu.');
    }

    public function karsiliksiz(Cek $cek)
    {
        DB::transaction(function () use ($cek) {

            $cek = Cek::whereKey($cek->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($cek->durum !== 'portfoyde') {
                throw ValidationException::withMessages([
                    'cek' => 'Yalnızca portföydeki çekler karşılıksız işaretlenebilir.',
                ]);
            }

            $tahsilat = Tahsilat::whereKey($cek->tahsilat_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tahsilat->durum !== 'beklemede') {
                throw ValidationException::withMessages([
                    'cek' => 'Bu çekin tahsilat durumu değiştirilemez.',
                ]);
            }

            $cek->durum = 'karsiliksiz';
            $cek->save();

            $tahsilat->durum = 'karsiliksiz';
            $tahsilat->save();
        });

        return redirect()
            ->route('cek.show', $cek->id)
            ->with('success', 'Çek karşılıksız olarak işaretlendi. Cari hesaba alacak kaydı oluşturulmadı.');
    }
}
