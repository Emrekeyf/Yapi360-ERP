<?php

namespace App\Http\Controllers;

use App\Models\StokHareketi;
use App\Models\Depo;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StokHareketiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'hareket_tipi' => 'nullable|in:giris,cikis,transfer',
            'depo_id' => 'nullable|exists:depos,id',
            'baslangic' => 'nullable|date_format:Y-m-d',
            'bitis' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('baslangic')
                    ? ['after_or_equal:baslangic']
                    : []),
            ],
        ]);

        $sorgu = StokHareketi::with([
            'urun',
            'depo',
            'hedefDepo',
            'cari'
        ]);

        if ($request->filled('hareket_tipi')) {
            $sorgu->where(
                'hareket_tipi',
                $request->hareket_tipi
            );
        }

        if ($request->filled('depo_id')) {
            $sorgu->where(function ($q) use ($request) {
                $q->where('depo_id', $request->depo_id)
                  ->orWhere('hedef_depo_id', $request->depo_id);
            });
        }

        if ($request->filled('baslangic')) {
            $baslangic = Carbon::parse(
                $request->baslangic,
                'Asia/Istanbul'
            )->startOfDay()->utc();

            $sorgu->where('islem_tarihi', '>=', $baslangic);
        }

        if ($request->filled('bitis')) {
            $bitis = Carbon::parse(
                $request->bitis,
                'Asia/Istanbul'
            )->startOfDay()->addDay()->utc();

            $sorgu->where('islem_tarihi', '<', $bitis);
        }

        $hareketler = $sorgu
            ->orderByDesc('islem_tarihi')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $depolar = Depo::all();

        $girisSayisi = StokHareketi::where(
            'hareket_tipi', 'giris'
        )->count();

        $cikisSayisi = StokHareketi::where(
            'hareket_tipi', 'cikis'
        )->count();

        $transferSayisi = StokHareketi::where(
            'hareket_tipi', 'transfer'
        )->count();

        return view('stok.hareketler', compact(
            'hareketler',
            'depolar',
            'girisSayisi',
            'cikisSayisi',
            'transferSayisi'
        ));
    }
}