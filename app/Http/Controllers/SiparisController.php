<?php

namespace App\Http\Controllers;

use App\Models\Cari;
use App\Models\Depo;
use App\Models\Siparis;
use App\Models\Urun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SiparisController extends Controller
{
    public function index()
    {
        $siparisler = Siparis::with(['cari', 'depo'])
            ->latest('id')
            ->paginate(20);

        return view('siparis.index', compact('siparisler'));
    }

    public function create()
    {
        $cariler = Cari::whereIn('cari_tipi', ['musteri', 'her_ikisi'])
            ->where('aktif', true)
            ->orderBy('unvan')
            ->get();

        $urunler = Urun::where('aktif', true)
            ->orderBy('urun_adi')
            ->get();

        $depolar = Depo::where('aktif', true)
            ->orderBy('depo_adi')
            ->get();

        return view('siparis.create', compact('cariler', 'urunler', 'depolar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cari_id' => ['required', 'exists:caris,id'],
            'depo_id' => ['required', 'exists:depos,id'],
            'siparis_tarihi' => ['required', 'date'],
            'teslim_tarihi' => ['nullable', 'date', 'after_or_equal:siparis_tarihi'],
            'aciklama' => ['nullable', 'string', 'max:5000'],
            'para_birimi' => ['required', 'in:TRY,USD,EUR'],
            'urun_id' => ['required', 'array', 'min:1'],
            'urun_id.*' => ['required', 'exists:uruns,id'],
            'miktar' => ['required', 'array'],
            'miktar.*' => ['required', 'numeric', 'gt:0'],
            'birim_fiyat' => ['required', 'array'],
            'birim_fiyat.*' => ['required', 'numeric', 'min:0'],
            'iskonto_orani' => ['nullable', 'array'],
            'iskonto_orani.*' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        if (
            count($validated['urun_id']) !== count($validated['miktar']) ||
            count($validated['urun_id']) !== count($validated['birim_fiyat'])
        ) {
            throw ValidationException::withMessages([
                'urun_id' => 'Ürün, miktar ve fiyat satırları eşleşmiyor.',
            ]);
        }

        $siparis = DB::transaction(function () use ($validated) {
            $araToplam = 0;
            $iskontoToplami = 0;
            $kdvToplami = 0;
            $kalemler = [];

            foreach ($validated['urun_id'] as $index => $urunId) {
                $urun = Urun::findOrFail($urunId);

                $miktar = (float) $validated['miktar'][$index];
                $birimFiyat = (float) $validated['birim_fiyat'][$index];
                $iskontoOrani = (float) ($validated['iskonto_orani'][$index] ?? 0);

                $brutTutar = round($miktar * $birimFiyat, 2);
                $iskontoTutari = round($brutTutar * $iskontoOrani / 100, 2);
                $netTutar = round($brutTutar - $iskontoTutari, 2);

                $kdvOrani = (float) $urun->kdv_orani;
                $kdvTutari = round($netTutar * $kdvOrani / 100, 2);
                $satirToplami = round($netTutar + $kdvTutari, 2);

                $araToplam += $brutTutar;
                $iskontoToplami += $iskontoTutari;
                $kdvToplami += $kdvTutari;

                $kalemler[] = [
                    'urun_id' => $urunId,
                    'miktar' => $miktar,
                    'birim_fiyat' => $birimFiyat,
                    'iskonto_orani' => $iskontoOrani,
                    'iskonto_tutari' => $iskontoTutari,
                    'kdv_orani' => $kdvOrani,
                    'kdv_tutari' => $kdvTutari,
                    'satir_toplami' => $satirToplami,
                ];
            }

            $siparis = Siparis::create([
                'cari_id' => $validated['cari_id'],
                'depo_id' => $validated['depo_id'],
                'siparis_no' => 'SIP-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'siparis_tarihi' => $validated['siparis_tarihi'],
                'teslim_tarihi' => $validated['teslim_tarihi'] ?? null,
                'durum' => 'beklemede',
                'aciklama' => $validated['aciklama'] ?? null,
                'ara_toplam' => round($araToplam, 2),
                'iskonto_tutari' => round($iskontoToplami, 2),
                'kdv_tutari' => round($kdvToplami, 2),
                'genel_toplam' => round($araToplam - $iskontoToplami + $kdvToplami, 2),
                'para_birimi' => $validated['para_birimi'],
            ]);

            $siparis->kalemler()->createMany($kalemler);

            return $siparis;
        });

        return redirect()
            ->route('siparis.show', $siparis->id)
            ->with('success', 'Sipariş başarıyla oluşturuldu.');
    }

    public function onayla(int $id)
    {
        $siparis = DB::transaction(function () use ($id) {
            $siparis = Siparis::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($siparis->durum !== 'beklemede') {
                throw ValidationException::withMessages([
                    'siparis' => 'Bu sipariş daha önce onaylanmış veya işlem görmüş.',
                ]);
            }

            if (!$siparis->depo_id) {
                throw ValidationException::withMessages([
                    'depo_id' => 'Sipariş için çıkış deposu seçilmemiş.',
                ]);
            }

            $siparis->update([
                'durum' => 'onaylandi',
            ]);

            return $siparis;
        });

        return redirect()
            ->route('siparis.show', $siparis->id)
            ->with('success', 'Sipariş onaylandı. Stok, irsaliye kesinleştirildiğinde düşülecektir.');
    }

    public function show(Siparis $sipari)
    {
        $sipari->load(['cari', 'depo', 'kalemler.urun']);

        return view('siparis.show', compact('sipari'));
    }
}
