<?php

namespace App\Http\Controllers;

use App\Services\ExcelService;
use App\Services\ExcelDogrulamaService;
use App\Services\ExcelAktarimService;
use App\Models\Urun;
use App\Models\Cari;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExcelController extends Controller
{
    public function index()
    {
        return view('excel.index');
    }

    private function imza(array $hazir): string
    {
        return hash('sha256', serialize($hazir));
    }

    public function onizleme(
        Request $request,
        ExcelService $excelService,
        ExcelDogrulamaService $dogrulamaService,
        ExcelAktarimService $aktarimService
    ) {
        $request->validate([
            'dosya' => 'required|file|mimes:xlsx|max:5120'
        ], [
            'dosya.required' => 'Excel dosyasi seciniz.',
            'dosya.mimes' => 'Yalnizca XLSX dosyasi yukleyiniz.',
            'dosya.max' => 'Dosya en fazla 5 MB olabilir.'
        ]);

        $yol = null;

        try {

            $eski = $request->session()->pull('excel_aktarim');

            if ($eski && isset($eski['dosya'])) {

                File::delete(
                    storage_path('app/excel/'.$eski['dosya'])
                );
            }

            $dosya = $request->file('dosya');

            $dosyaAdi = $dosya->getClientOriginalName();

            $token = (string) Str::uuid();

            $geciciAd = $token.'.xlsx';

            $klasor = storage_path('app/excel');

            File::ensureDirectoryExists($klasor);

            $yol = $klasor.DIRECTORY_SEPARATOR.$geciciAd;

            $dosya->move($klasor, $geciciAd);

            $sayfalar = $excelService->oku($yol);

            $raporlar = $dogrulamaService->kontrol($sayfalar);

            $hazir = $aktarimService->hazirla($sayfalar);

            $aktarimOzeti = [
                'urun' => count($hazir['urunler']),
                'cari' => count($hazir['cariler']),
                'atlanan' => count($hazir['atlananlar'])
            ];

            $aktarimOzeti['toplam'] =
                $aktarimOzeti['urun'] +
                $aktarimOzeti['cari'];

            $request->session()->put('excel_aktarim', [
                'token' => $token,
                'dosya' => $geciciAd,
                'hash' => hash_file('sha256', $yol),
                'veri_imzasi' => $this->imza($hazir),
                'ozet' => $aktarimOzeti,
                'zaman' => time()
            ]);

            return view(
                'excel.onizleme',
                compact(
                    'sayfalar',
                    'dosyaAdi',
                    'raporlar',
                    'aktarimOzeti',
                    'token'
                )
            );

        } catch (\Throwable $e) {

            if ($yol !== null) {
                File::delete($yol);
            }

            $request->session()->forget('excel_aktarim');

            report($e);

            return back()->withErrors([
                'dosya' => 'Excel analiz islemi tamamlanamadi.'
            ]);
        }
    }

    public function aktar(
        Request $request,
        ExcelService $excelService,
        ExcelAktarimService $aktarimService
    ) {
        $request->validate([
            'token' => 'required|uuid',
            'onay' => 'accepted'
        ]);

        $kayit = $request->session()->get('excel_aktarim');

        if (
            !$kayit ||
            !isset($kayit['veri_imzasi']) ||
            !hash_equals($kayit['token'], $request->token)
        ) {
            return redirect()->route('excel.index')
                ->withErrors([
                    'dosya' => 'Dosyayi yeniden analiz ediniz.'
                ]);
        }

        $yol = storage_path(
            'app/excel/'.$kayit['dosya']
        );

        if (
            !is_file($yol) ||
            time() - $kayit['zaman'] > 1800 ||
            hash_file('sha256', $yol) !== $kayit['hash']
        ) {

            File::delete($yol);

            $request->session()->forget('excel_aktarim');

            return redirect()->route('excel.index')
                ->withErrors([
                    'dosya' => 'Dosyayi yeniden analiz ediniz.'
                ]);
        }

        try {

            $sayfalar = $excelService->oku($yol);

            $sonuc = DB::transaction(
                function () use (
                    $sayfalar,
                    $aktarimService,
                    $kayit
                ) {

                    $hazir = $aktarimService->hazirla($sayfalar);

                    if (!hash_equals(
                        $kayit['veri_imzasi'],
                        $this->imza($hazir)
                    )) {
                        throw new RuntimeException(
                            'Onaylanan aktarim verileri degisti.'
                        );
                    }

                    $urunSayisi = count($hazir['urunler']);

                    $cariSayisi = count($hazir['cariler']);

                    if ($urunSayisi + $cariSayisi === 0) {

                        throw new RuntimeException(
                            'Aktarilabilir kayit bulunamadi.'
                        );
                    }

                    foreach ($hazir['urunler'] as $veri) {
                        Urun::create($veri);
                    }

                    foreach ($hazir['cariler'] as $veri) {
                        Cari::create($veri);
                    }

                    return [
                        'urun' => $urunSayisi,
                        'cari' => $cariSayisi,
                        'toplam' => $urunSayisi + $cariSayisi,
                        'atlanan' => count($hazir['atlananlar']),
                        'atlananlar' => $hazir['atlananlar']
                    ];
                }
            );

        } catch (\Throwable $e) {

            report($e);

            $request->session()->forget('excel_aktarim');

            File::delete($yol);

            return redirect()->route('excel.index')
                ->withErrors([
                    'dosya' =>
                        'Aktarim tamamlanamadi. Dosyayi yeniden analiz ediniz.'
                ]);
        }

        $request->session()->forget('excel_aktarim');

        File::delete($yol);

        return view('excel.sonuc', compact('sonuc'));
    }
}