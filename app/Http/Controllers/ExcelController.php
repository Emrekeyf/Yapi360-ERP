<?php

namespace App\Http\Controllers;

use App\Services\ExcelService;
use App\Services\ExcelDogrulamaService;
use App\Services\ExcelAktarimService;
use App\Models\Urun;
use App\Models\Cari;
use App\Models\Depo;
use App\Models\Stok;
use App\Models\StokHareketi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelController extends Controller
{
    public function index()
    {
        return view('excel.index');
    }

    /**
     * Excel dışa aktarma.
     * Türler: tumu, urunler, cariler, depolar, stoklar, hareketler
     */
    public function indir(Request $request)
    {
        $tur = $request->query('tur', 'tumu');

        $izinliTurler = [
            'tumu',
            'urunler',
            'cariler',
            'depolar',
            'stoklar',
            'hareketler',
        ];

        abort_unless(in_array($tur, $izinliTurler, true), 404);

        $excel = new Spreadsheet();
        $excel->removeSheetByIndex(0);

        $sayfalar = [];

        if (in_array($tur, ['tumu', 'urunler'], true)) {
            $sayfalar['Ürünler'] = [
                'Ürün Kodu',
                'Ürün Adı',
                'Kategori',
                'Birim',
                'Birim Çevrim',
                'Alış Fiyatı',
                'Satış Fiyatı',
                'KDV Oranı',
                'Kritik Stok',
                'Barkod',
                'Tedarikçi',
                'Aktif',
            ];

            foreach (Urun::orderBy('id')->get() as $urun) {
                $sayfalar['Ürünler'][] = [
                    $urun->stok_kodu,
                    $urun->urun_adi,
                    $urun->kategori,
                    $urun->birim,
                    $urun->birim_cevrim,
                    $urun->alis_fiyati,
                    $urun->satis_fiyati,
                    $urun->kdv_orani,
                    $urun->kritik_stok,
                    $urun->barkod,
                    $urun->tedarikci,
                    $urun->aktif ? 'Evet' : 'Hayır',
                ];
            }
        }

        if (in_array($tur, ['tumu', 'cariler'], true)) {
            $sayfalar['Cariler'] = [
                'Cari Kodu',
                'Ünvan',
                'Cari Tipi',
                'Vergi No',
                'Vergi Dairesi',
                'Telefon',
                'E-posta',
                'İl',
                'İlçe',
                'Adres',
                'Risk Limiti',
                'Limitsiz Risk',
                'Açılış Bakiyesi',
                'Bakiye Yönü',
                'Döviz',
                'Açılış Bakiye Tarihi',
                'Son İşlem Tarihi',
                'Satışçı',
                'Notlar',
                'Aktif',
            ];

            foreach (Cari::orderBy('id')->get() as $cari) {
                $sayfalar['Cariler'][] = [
                    $cari->cari_kodu,
                    $cari->unvan,
                    $cari->cari_tipi,
                    $cari->vergi_no,
                    $cari->vergi_dairesi,
                    $cari->telefon,
                    $cari->email,
                    $cari->il,
                    $cari->ilce,
                    $cari->adres,
                    $cari->risk_limiti,
                    $cari->limitsiz_risk ? 'Evet' : 'Hayır',
                    $cari->acilis_bakiyesi,
                    $cari->bakiye_yonu,
                    $cari->doviz,
                    $cari->acilis_bakiye_tarihi,
                    $cari->son_islem_tarihi,
                    $cari->satisci,
                    $cari->notlar,
                    $cari->aktif ? 'Evet' : 'Hayır',
                ];
            }
        }

        if (in_array($tur, ['tumu', 'depolar'], true)) {
            $sayfalar['Depolar'] = [
                'Depo Kodu',
                'Depo Adı',
                'Adres',
                'İl',
                'İlçe',
                'Sorumlu',
                'Telefon',
                'Aktif',
            ];

            foreach (Depo::orderBy('id')->get() as $depo) {
                $sayfalar['Depolar'][] = [
                    $depo->depo_kodu,
                    $depo->depo_adi,
                    $depo->adres,
                    $depo->il,
                    $depo->ilce,
                    $depo->sorumlu,
                    $depo->telefon,
                    $depo->aktif ? 'Evet' : 'Hayır',
                ];
            }
        }

        if (in_array($tur, ['tumu', 'stoklar'], true)) {
            $sayfalar['Güncel Stoklar'] = [
                'Ürün Kodu',
                'Ürün Adı',
                'Depo Kodu',
                'Depo Adı',
                'Miktar',
            ];

            $stoklar = Stok::with(['urun', 'depo'])
                ->orderBy('depo_id')
                ->orderBy('urun_id')
                ->get();

            foreach ($stoklar as $stok) {
                $sayfalar['Güncel Stoklar'][] = [
                    $stok->urun?->stok_kodu,
                    $stok->urun?->urun_adi,
                    $stok->depo?->depo_kodu,
                    $stok->depo?->depo_adi,
                    $stok->miktar,
                ];
            }
        }

        if (in_array($tur, ['tumu', 'hareketler'], true)) {
            $sayfalar['Stok Hareketleri'] = [
                'Tarih',
                'Hareket Tipi',
                'Ürün Kodu',
                'Ürün Adı',
                'Kaynak Depo',
                'Hedef Depo',
                'Cari',
                'Miktar',
                'Birim Fiyat',
                'Belge No',
                'Açıklama',
            ];

            $hareketler = StokHareketi::with([
                'urun',
                'depo',
                'hedefDepo',
                'cari',
            ])->orderBy('id')->get();

            foreach ($hareketler as $hareket) {
                $sayfalar['Stok Hareketleri'][] = [
                    $hareket->islem_tarihi,
                    $hareket->hareket_tipi,
                    $hareket->urun?->stok_kodu,
                    $hareket->urun?->urun_adi,
                    $hareket->depo?->depo_adi,
                    $hareket->hedefDepo?->depo_adi,
                    $hareket->cari?->unvan,
                    $hareket->miktar,
                    $hareket->birim_fiyat,
                    $hareket->belge_no,
                    $hareket->aciklama,
                ];
            }
        }

        foreach ($sayfalar as $baslik => $satirlar) {
            // İlk satırdaki başlıkları tek bir Excel satırına dönüştür.
            $basliklar = [];

            while (
                isset($satirlar[0]) &&
                !is_array($satirlar[0])
            ) {
                $basliklar[] = array_shift($satirlar);
            }

            array_unshift($satirlar, $basliklar);

            $sayfa = $excel->createSheet();
            $sayfa->setTitle($baslik);
            $sayfa->fromArray($satirlar, null, 'A1');

            $sonSutun = $sayfa->getHighestColumn();
            $sonSatir = $sayfa->getHighestRow();

            $sayfa->getStyle("A1:{$sonSutun}1")
                ->getFont()
                ->setBold(true);

            $sayfa->freezePane('A2');
            $sayfa->setAutoFilter("A1:{$sonSutun}{$sonSatir}");

            foreach (range('A', $sonSutun) as $sutun) {
                $sayfa->getColumnDimension($sutun)
                    ->setAutoSize(true);
            }
        }

        $excel->setActiveSheetIndex(0);

        $dosyaAdi = 'yapi360_' . $tur . '_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(
            function () use ($excel) {
                $writer = new Xlsx($excel);
                $writer->save('php://output');
                $excel->disconnectWorksheets();
            },
            $dosyaAdi,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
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
            'dosya' => 'required|file|mimes:xlsx|max:5120',
        ], [
            'dosya.required' => 'Excel dosyası seçiniz.',
            'dosya.mimes' => 'Yalnızca XLSX dosyası yükleyiniz.',
            'dosya.max' => 'Dosya en fazla 5 MB olabilir.',
        ]);

        $yol = null;

        try {
            $eski = $request->session()->pull('excel_aktarim');

            if ($eski && isset($eski['dosya'])) {
                File::delete(
                    storage_path('app/excel/' . $eski['dosya'])
                );
            }

            $dosya = $request->file('dosya');
            $dosyaAdi = $dosya->getClientOriginalName();
            $token = (string) Str::uuid();
            $geciciAd = $token . '.xlsx';
            $klasor = storage_path('app/excel');

            File::ensureDirectoryExists($klasor);

            $yol = $klasor . DIRECTORY_SEPARATOR . $geciciAd;
            $dosya->move($klasor, $geciciAd);

            $sayfalar = $excelService->oku($yol);
            $raporlar = $dogrulamaService->kontrol($sayfalar);
            $hazir = $aktarimService->hazirla($sayfalar);

            $aktarimOzeti = [
                'urun' => count($hazir['urunler']),
                'cari' => count($hazir['cariler']),
                'atlanan' => count($hazir['atlananlar']),
                'duzeltilen' => count($hazir['duzeltilenler']),
                'aktarilmayan' => count($hazir['aktarilmayanlar']),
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
                'zaman' => time(),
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
                'dosya' => 'Excel analiz işlemi tamamlanamadı.',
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
            'onay' => 'accepted',
        ]);

        $kayit = $request->session()->get('excel_aktarim');

        if (
            !$kayit ||
            !isset($kayit['veri_imzasi']) ||
            !hash_equals($kayit['token'], $request->token)
        ) {
            return redirect()->route('excel.index')
                ->withErrors([
                    'dosya' => 'Dosyayı yeniden analiz ediniz.',
                ]);
        }

        $yol = storage_path(
            'app/excel/' . $kayit['dosya']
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
                    'dosya' => 'Dosyayı yeniden analiz ediniz.',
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
                            'Onaylanan aktarım verileri değişti.'
                        );
                    }

                    $urunSayisi = count($hazir['urunler']);
                    $cariSayisi = count($hazir['cariler']);

                    if ($urunSayisi + $cariSayisi === 0) {
                        throw new RuntimeException(
                            'Aktarılabilir kayıt bulunamadı.'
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
                        'atlananlar' => $hazir['atlananlar'],
                        'duzeltilenler' => $hazir['duzeltilenler'],
                        'aktarilmayanlar' => $hazir['aktarilmayanlar'],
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
                        'Aktarım tamamlanamadı. Dosyayı yeniden analiz ediniz.',
                ]);
        }

        $request->session()->forget('excel_aktarim');
        File::delete($yol);

        return view('excel.sonuc', compact('sonuc'));
    }
}