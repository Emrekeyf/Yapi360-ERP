<?php

namespace App\Http\Controllers;

use App\Models\Fatura;
use App\Models\Irsaliye;
use App\Services\FaturaService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FaturaController extends Controller
{
    public function index()
    {
        $faturalar = Fatura::with(['cari', 'irsaliye'])
            ->latest('id')
            ->paginate(20);

        return view('fatura.index', compact('faturalar'));
    }

    public function show(Fatura $fatura)
    {
        $fatura->load([
            'cari',
            'irsaliye',
            'kalemler.urun',
            'tahsilatlar',
        ]);

        return view('fatura.show', compact('fatura'));
    }

    public function olusturForm(Irsaliye $irsaliye)
    {
        $irsaliye->load(['cari', 'kalemler.urun']);

        if ($irsaliye->durum !== 'kesinlesti') {
            throw ValidationException::withMessages([
                'irsaliye' => 'Yalnızca kesinleşmiş irsaliyeler faturalanabilir.',
            ]);
        }

        if (Fatura::where('irsaliye_id', $irsaliye->id)->exists()) {
            throw ValidationException::withMessages([
                'irsaliye' => 'Bu irsaliye zaten faturalanmış.',
            ]);
        }

        return view('fatura.create', compact('irsaliye'));
    }

    public function store(
        Request $request,
        Irsaliye $irsaliye,
        FaturaService $faturaService
    ) {
        $validated = $request->validate([
            'fatura_tarihi' => ['required', 'date'],
            'vade_tarihi' => ['nullable', 'date', 'after_or_equal:fatura_tarihi'],
            'aciklama' => ['nullable', 'string', 'max:5000'],
        ]);

        $fatura = $faturaService->olustur(
            irsaliyeId: (int) $irsaliye->id,
            faturaTarihi: $validated['fatura_tarihi'],
            vadeTarihi: $validated['vade_tarihi'] ?? null,
            aciklama: $validated['aciklama'] ?? null
        );

        return redirect()
            ->route('fatura.show', $fatura->id)
            ->with('success', 'Fatura oluşturuldu ve cari hesaba borç kaydedildi.');
    }
}
