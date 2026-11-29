<?php

namespace App\Http\Controllers;

use App\Models\Depo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'arama' => 'nullable|string|max:255',
            'durum' => 'nullable|in:0,1',
        ]);

        $sorgu = Depo::withCount([
            'stoklar as stoklu_urun_sayisi' => function ($q) {
                $q->where('miktar', '>', 0);
            }
        ]);

        if ($request->filled('arama')) {
            $arama = $request->arama;

            $sorgu->where(function ($q) use ($arama) {
                $q->where('depo_kodu', 'like', "%{$arama}%")
                  ->orWhere('depo_adi', 'like', "%{$arama}%")
                  ->orWhere('il', 'like', "%{$arama}%")
                  ->orWhere('sorumlu', 'like', "%{$arama}%");
            });
        }

        if ($request->filled('durum')) {
            $sorgu->where('aktif', $request->durum);
        }

        $depolar = $sorgu
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $toplamDepo = Depo::count();
        $aktifDepo = Depo::where('aktif', true)->count();
        $pasifDepo = Depo::where('aktif', false)->count();

        return view('depo.index', compact(
            'depolar',
            'toplamDepo',
            'aktifDepo',
            'pasifDepo'
        ));
    }

    private function kurallar($id = null)
    {
        $kod = Rule::unique('depos', 'depo_kodu');

        if ($id !== null) {
            $kod->ignore($id);
        }

        return [
            'depo_kodu' => ['required', 'string', 'max:50', $kod],
            'depo_adi' => 'required|string|max:255',
            'adres' => 'nullable|string|max:10000',
            'il' => 'nullable|string|max:100',
            'ilce' => 'nullable|string|max:100',
            'sorumlu' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:30',
            'aktif' => 'required|boolean',
        ];
    }

    public function create()
    {
        $depo = new Depo(['aktif' => true]);

        return view('depo.form', compact('depo'));
    }

    public function store(Request $request)
    {
        $veriler = $request->validate(
            $this->kurallar(),
            [
                'depo_kodu.unique' =>
                    'Bu depo kodu zaten kullanılmaktadır.',
            ]
        );

        Depo::create($veriler);

        return redirect()
            ->route('depo.index')
            ->with('success', 'Yeni depo başarıyla kaydedildi.');
    }

    public function edit(Depo $depo)
    {
        return view('depo.form', compact('depo'));
    }

    public function update(Request $request, Depo $depo)
    {
        $veriler = $request->validate(
            $this->kurallar($depo->id),
            [
                'depo_kodu.unique' =>
                    'Bu depo kodu zaten kullanılmaktadır.',
            ]
        );

        DB::transaction(function () use ($depo, $veriler) {

            $kayit = Depo::whereKey($depo->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$veriler['aktif'] &&
                $kayit->stoklar()
                    ->where('miktar', '!=', 0)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'aktif' => 'Stoku bulunan depo pasif yapılamaz.',
                ]);
            }

            $kayit->update($veriler);
        });

        return redirect()
            ->route('depo.index')
            ->with('success', 'Depo başarıyla güncellendi.');
    }

    public function show(Depo $depo)
    {
        $stoklar = $depo->stoklar()
            ->with('urun')
            ->orderBy('urun_id')
            ->paginate(20);

        return view('depo.show', compact(
            'depo',
            'stoklar'
        ));
    }
}