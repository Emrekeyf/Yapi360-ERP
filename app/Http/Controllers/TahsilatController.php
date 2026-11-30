<?php

namespace App\Http\Controllers;

use App\Models\Cari;
use App\Models\Fatura;
use App\Models\Tahsilat;
use App\Services\TahsilatService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahsilatController extends Controller
{
    public function index()
    {
        $tahsilatlar = Tahsilat::with(['cari', 'fatura', 'cek'])
            ->latest('tarih')
            ->paginate(20);

        return view('tahsilat.index', compact('tahsilatlar'));
    }

    public function create(Request $request)
    {
        $cariler = Cari::where('aktif', 1)
            ->orderBy('unvan')
            ->get();

        $faturalar = Fatura::with('cari')
            ->whereIn('durum', ['acik', 'kismi_odendi'])
            ->latest('fatura_tarihi')
            ->get();

        $secilenFatura = null;

        if ($request->filled('fatura_id')) {
            $secilenFatura = Fatura::with('cari')
                ->findOrFail($request->integer('fatura_id'));
        }

        return view('tahsilat.create', compact(
            'cariler',
            'faturalar',
            'secilenFatura'
        ));
    }

    public function store(
        Request $request,
        TahsilatService $tahsilatService
    ) {
        $validated = $request->validate([
            'cari_id' => ['required', 'integer', 'exists:caris,id'],
            'fatura_id' => ['nullable', 'integer', 'exists:faturas,id'],
            'tarih' => ['required', 'date'],
            'tutar' => ['required', 'numeric', 'gt:0'],
            'para_birimi' => ['required', 'string', 'size:3'],
            'yontem' => [
                'required',
                Rule::in(['nakit', 'havale', 'eft', 'kredi_karti', 'cek']),
            ],
            'banka' => ['nullable', 'string', 'max:150'],
            'referans_no' => ['nullable', 'string', 'max:150'],
            'cek_no' => ['required_if:yontem,cek', 'nullable', 'string', 'max:100'],
            'cek_vade_tarihi' => ['required_if:yontem,cek', 'nullable', 'date'],
            'aciklama' => ['nullable', 'string', 'max:5000'],
        ]);

        $tahsilat = $tahsilatService->olustur(
            (int) $validated['cari_id'],
            isset($validated['fatura_id'])
                ? (int) $validated['fatura_id']
                : null,
            $validated['tarih'],
            (float) $validated['tutar'],
            strtoupper($validated['para_birimi']),
            $validated['yontem'],
            $validated['banka'] ?? null,
            $validated['referans_no'] ?? null,
            $validated['aciklama'] ?? null,
            $validated['cek_no'] ?? null,
            $validated['cek_vade_tarihi'] ?? null
        );

        return redirect()
            ->route('tahsilat.show', $tahsilat->id)
            ->with('success', 'Tahsilat kaydı oluşturuldu.');
    }

    public function show(Tahsilat $tahsilat)
    {
        $tahsilat->load([
            'cari',
            'fatura',
            'cek',
            'cariHareketleri'
        ]);

        return view('tahsilat.show', compact('tahsilat'));
    }
}
