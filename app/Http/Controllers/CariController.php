<?php

namespace App\Http\Controllers;

use App\Models\Cari;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CariController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'arama' => 'nullable|string|max:255',
            'durum' => 'nullable|in:0,1',
            'tip' => 'nullable|in:musteri,tedarikci,her_ikisi',
        ]);

        $sorgu = Cari::query();

        if ($request->filled('arama')) {
            $arama = $request->arama;

            $sorgu->where(function ($q) use ($arama) {
                $q->where('cari_kodu', 'like', "%{$arama}%")
                  ->orWhere('unvan', 'like', "%{$arama}%")
                  ->orWhere('vergi_no', 'like', "%{$arama}%")
                  ->orWhere('telefon', 'like', "%{$arama}%");
            });
        }

        if ($request->filled('durum')) {
            $sorgu->where('aktif', $request->durum);
        }

        if ($request->filled('tip')) {
            $sorgu->where('cari_tipi', $request->tip);
        }

        $cariler = $sorgu
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $toplamCari = Cari::count();
        $aktifCari = Cari::where('aktif', true)->count();
        $pasifCari = Cari::where('aktif', false)->count();

        $musteriSayisi = Cari::whereIn(
            'cari_tipi', ['musteri', 'her_ikisi']
        )->count();

        $tedarikciSayisi = Cari::whereIn(
            'cari_tipi', ['tedarikci', 'her_ikisi']
        )->count();

        return view('cari.index', compact(
            'cariler',
            'toplamCari',
            'aktifCari',
            'pasifCari',
            'musteriSayisi',
            'tedarikciSayisi'
        ));
    }

    private function kurallar($id = null)
    {
        $kod = Rule::unique('caris', 'cari_kodu');

        if ($id !== null) {
            $kod->ignore($id);
        }

        return [
            'cari_kodu' => ['required', 'string', 'max:50', $kod],
            'unvan' => 'required|string|max:255',
            'cari_tipi' => 'required|in:musteri,tedarikci,her_ikisi',
            'vergi_no' => 'nullable|regex:/^[0-9]{10,11}$/',
            'vergi_dairesi' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'il' => 'nullable|string|max:100',
            'ilce' => 'nullable|string|max:100',
            'adres' => 'nullable|string|max:10000',
            'risk_limiti' => 'nullable|numeric|min:0|decimal:0,2|lt:10000000000000000',
            'limitsiz_risk' => 'required|boolean',
            'acilis_bakiyesi' => 'nullable|numeric|min:0|decimal:0,2|lt:10000000000000000',
            'bakiye_yonu' => 'nullable|required_with:acilis_bakiyesi|in:B,A',
            'doviz' => 'nullable|required_with:acilis_bakiyesi|regex:/^[A-Z]{3}$/',
            'acilis_bakiye_tarihi' => 'nullable|required_with:acilis_bakiyesi|date_format:Y-m-d',
            'satisci' => 'nullable|string|max:255',
            'notlar' => 'nullable|string|max:10000',
            'aktif' => 'required|boolean',
        ];
    }

    private function mesajlar()
    {
        return [
            'cari_kodu.unique' =>
                'Bu cari kodu zaten kullanılmaktadır.',
            'vergi_no.regex' =>
                'Vergi veya kimlik numarası 10 ya da 11 rakam olmalıdır.',
            'email.email' =>
                'Geçerli bir e-posta adresi giriniz.',
            'required_with' =>
                ':attribute alanı açılış bakiyesi girildiğinde zorunludur.',
            'doviz.regex' =>
                'Döviz kodu üç büyük harften oluşmalıdır.',
            'decimal' =>
                ':attribute en fazla iki ondalık basamak içermelidir.',
        ];
    }

    public function create()
    {
        $cari = new Cari([
            'aktif' => true,
            'limitsiz_risk' => false,
            'doviz' => 'TRY',
        ]);

        return view('cari.form', compact('cari'));
    }

    public function store(Request $request)
    {
        $veriler = $request->validate(
            $this->kurallar(),
            $this->mesajlar()
        );

        Cari::create($veriler);

        return redirect()
            ->route('cari.index')
            ->with('success', 'Yeni cari başarıyla kaydedildi.');
    }

    public function edit(Cari $cari)
    {
        return view('cari.form', compact('cari'));
    }

    public function update(Request $request, Cari $cari)
    {
        $veriler = $request->validate(
            $this->kurallar($cari->id),
            $this->mesajlar()
        );

        $cari->update($veriler);

        return redirect()
            ->route('cari.index')
            ->with('success', 'Cari başarıyla güncellendi.');
    }

    public function show(Cari $cari)
    {
        $hareketler = $cari->stokHareketleri()
            ->with(['urun', 'depo'])
            ->orderByDesc('islem_tarihi')
            ->orderByDesc('id')
            ->paginate(20);

        return view('cari.show', compact(
            'cari',
            'hareketler'
        ));
    }
}