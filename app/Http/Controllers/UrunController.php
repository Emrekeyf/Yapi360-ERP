<?php

namespace App\Http\Controllers;

use App\Models\Urun;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UrunController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'arama' => 'nullable|string|max:255',
            'durum' => 'nullable|in:1,0',
        ]);

        $sorgu = Urun::withSum('stoklar', 'miktar');

        if ($request->filled('arama')) {
            $arama = $request->arama;

            $sorgu->where(function ($q) use ($arama) {
                $q->where('urun_adi', 'like', "%{$arama}%")
                  ->orWhere('stok_kodu', 'like', "%{$arama}%")
                  ->orWhere('kategori', 'like', "%{$arama}%")
                  ->orWhere('barkod', 'like', "%{$arama}%");
            });
        }

        if ($request->filled('durum')) {
            $sorgu->where('aktif', $request->durum);
        }

        $urunler = $sorgu
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $toplamUrun = Urun::count();
        $aktifUrun = Urun::where('aktif', true)->count();
        $pasifUrun = Urun::where('aktif', false)->count();

        $kritikUrun = Urun::where('aktif', true)
            ->whereNotNull('kritik_stok')
            ->whereRaw(
                'COALESCE((SELECT SUM(miktar) FROM stoks
                WHERE stoks.urun_id = uruns.id), 0) <= kritik_stok'
            )->count();

        return view('urun.index', compact(
            'urunler',
            'toplamUrun',
            'aktifUrun',
            'pasifUrun',
            'kritikUrun'
        ));
    }

    private function kurallar($id = null)
    {
        $stokKodu = Rule::unique('uruns', 'stok_kodu');

        if ($id !== null) {
            $stokKodu->ignore($id);
        }

        return [
            'stok_kodu' => [
                'required', 'string', 'max:50', $stokKodu
            ],
            'urun_adi' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'birim' => 'required|string|max:30',
            'birim_cevrim' => 'nullable|string|max:100',
            'alis_fiyati' => 'nullable|numeric|min:0|decimal:0,2|lt:10000000000000000',
            'satis_fiyati' => 'nullable|numeric|min:0|decimal:0,2|lt:10000000000000000',
            'kdv_orani' => 'required|numeric|min:0|max:100|decimal:0,2',
            'kritik_stok' => 'nullable|numeric|min:0|decimal:0,3|lt:1000000000000000',
            'barkod' => 'nullable|string|max:50',
            'tedarikci' => 'nullable|string|max:255',
            'aktif' => 'required|boolean',
        ];
    }

    private function mesajlar()
    {
        return [
            'stok_kodu.unique' => 'Bu stok kodu zaten kullanılmaktadır.',
            'required' => ':attribute alanı zorunludur.',
            'numeric' => ':attribute sayısal olmalıdır.',
            'decimal' => ':attribute geçersiz ondalık basamak içeriyor.',
            'boolean' => ':attribute geçerli bir durum olmalıdır.',
            'string' => ':attribute metin olmalıdır.',
            'lt' => ':attribute izin verilen üst sınırı aşmaktadır.',
        ];
    }

    public function create()
    {
        return view('urun.create');
    }

    public function store(Request $request)
    {
        $veriler = $request->validate(
            $this->kurallar(),
            $this->mesajlar()
        );

        Urun::create($veriler);

        return redirect()
            ->route('urun.index')
            ->with('success', 'Yeni ürün başarıyla kaydedildi.');
    }

    public function edit(Urun $urun)
    {
        return view('urun.edit', compact('urun'));
    }

    public function update(Request $request, Urun $urun)
    {
        $veriler = $request->validate(
            $this->kurallar($urun->id),
            $this->mesajlar()
        );

        DB::transaction(function () use ($urun, $veriler) {

            $kayit = Urun::whereKey($urun->id)
                ->lockForUpdate()
                ->firstOrFail();

            $stokVar = $kayit->stoklar()
                ->where('miktar', '!=', 0)
                ->exists();

            if ($stokVar && !$veriler['aktif']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'aktif' => 'Stoku bulunan ürün pasif yapılamaz.',
                ]);
            }

            if (
                ($stokVar || $kayit->stokHareketleri()->exists())
                && (
                    $kayit->birim !== $veriler['birim']
                    || $kayit->birim_cevrim !== ($veriler['birim_cevrim'] ?? null)
                )
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'birim' => 'Stoku veya hareket geçmişi bulunan ürünün birim bilgileri değiştirilemez.',
                ]);
            }

            $kayit->update($veriler);
        });

        return redirect()
            ->route('urun.index')
            ->with('success', 'Ürün başarıyla güncellendi.');
    }

    public function show(Urun $urun)
    {
        $urun->load(['stoklar.depo']);

        $hareketler = $urun->stokHareketleri()
            ->with(['depo', 'hedefDepo', 'cari'])
            ->orderByDesc('islem_tarihi')
            ->orderByDesc('id')
            ->paginate(20);

        $toplamStok = $urun->stoklar->sum('miktar');

        return view('urun.show', compact(
            'urun',
            'hareketler',
            'toplamStok'
        ));
    }
}