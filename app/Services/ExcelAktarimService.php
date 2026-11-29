<?php

namespace App\Services;

use App\Models\Urun;
use App\Models\Cari;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class ExcelAktarimService
{
    public function __construct(
        protected ExcelTemizlemeService $temizleme,
        protected ExcelDogrulamaService $dogrulama
    ) {}

    public function hazirla(array $sayfalar): array
    {
        $raporlar = $this->dogrulama->kontrol($sayfalar);

        $sonuc = [
            'urunler' => [],
            'cariler' => [],
            'atlananlar' => [],
        ];

        foreach ($raporlar as $rapor) {

            $ad = $rapor['sayfa'];

            $cariMi = $ad === 'Cariler';

            $hamKayitlar = [];

            foreach ($sayfalar as $sayfa) {

                if ($sayfa['sayfa'] === $ad) {

                    foreach ($sayfa['kayitlar'] as $kayit) {

                        $hamKayitlar[$kayit['satir_no']] =
                            $kayit['veriler'];
                    }
                }
            }

            foreach ($rapor['kayitlar'] as $kayit) {

                $satir = $kayit['satir_no'];

                $hatalar = $kayit['hatalar'];

                if (!empty($hatalar)) {

                    $sonuc['atlananlar'][] = [
                        'sayfa' => $ad,
                        'satir' => $satir,
                        'kod' => $kayit['kod'],
                        'isim' => $kayit['isim'],
                        'hatalar' => $hatalar
                    ];

                    continue;
                }

                $v = $hamKayitlar[$satir];

                try {

                    foreach ($v as $hucre) {

                        if (
                            is_string($hucre) &&
                            str_starts_with(ltrim($hucre), '=')
                        ) {
                            throw new RuntimeException(
                                'Formül içeren kayıt incelenmeli.'
                            );
                        }
                    }

                    $veri = $cariMi
                        ? $this->cariHazirla($v)
                        : $this->urunHazirla($v);

                    $validator = Validator::make(
                        $veri,
                        $cariMi
                            ? $this->cariKurallari()
                            : $this->urunKurallari()
                    );

                    if ($validator->fails()) {

                        throw new RuntimeException(
                            implode(
                                ' | ',
                                $validator->errors()->all()
                            )
                        );
                    }

                    $anahtar = $cariMi
                        ? 'cariler'
                        : 'urunler';

                    $sonuc[$anahtar][] = $veri;

                } catch (
                    \InvalidArgumentException |
                    RuntimeException $e
                ) {

                    $sonuc['atlananlar'][] = [
                        'sayfa' => $ad,
                        'satir' => $satir,
                        'kod' => $kayit['kod'],
                        'isim' => $kayit['isim'],
                        'hatalar' => [$e->getMessage()]
                    ];
                }
            }
        }

        return $sonuc;
    }

    private function urunHazirla(array $v): array
    {
        $t = $this->temizleme;

        $satis = $v[6] ?? null;

        if (is_string($satis)) {

            $satis = preg_replace(
                '/\s*(?:\+\s*kdv|\(?kdv\s+hariç\)?)\s*$/iu',
                '',
                $satis
            );
        }

        return [
            'stok_kodu' => $t->metin($v[0] ?? null),
            'urun_adi' => $t->metin($v[1] ?? null),
            'kategori' => $t->metin($v[2] ?? null),
            'birim' => $t->birim($v[3] ?? null),
            'birim_cevrim' => $t->metin($v[4] ?? null),

            'alis_fiyati' => $this->ondalik(
                $t->sayi($v[5] ?? null), 2
            ),

            'satis_fiyati' => $this->ondalik(
                $t->sayi($satis), 2
            ),

            'kdv_orani' => $this->ondalik(
                $t->kdv($v[7] ?? null), 2
            ),

            'kritik_stok' => $this->ondalik(
                $t->sayi($v[10] ?? null), 3
            ),

            'barkod' => $t->metin($v[11] ?? null),
            'tedarikci' => $t->metin($v[12] ?? null),
            'aktif' => true
        ];
    }

    private function cariHazirla(array $v): array
    {
        $t = $this->temizleme;

        return [
            'cari_kodu' => $t->metin($v[0] ?? null),
            'unvan' => $t->metin($v[1] ?? null),
            'cari_tipi' => $t->cariTipi($v[2] ?? null),
            'vergi_no' => $t->metin($v[3] ?? null),
            'vergi_dairesi' => $t->metin($v[4] ?? null),
            'telefon' => $t->metin($v[5] ?? null),
            'email' => $t->metin($v[6] ?? null),
            'il' => $t->metin($v[7] ?? null),
            'ilce' => $t->metin($v[8] ?? null),

            'adres' => null,

            // Mali bilgiler ayrıca onaylanacak.
            'risk_limiti' => null,
            'limitsiz_risk' => false,
            'acilis_bakiyesi' => null,
            'bakiye_yonu' => null,
            'doviz' => null,
            'acilis_bakiye_tarihi' => null,

            'son_islem_tarihi' =>
                $t->tarih($v[13] ?? null),

            'satisci' => $t->metin($v[14] ?? null),
            'notlar' => $t->metin($v[15] ?? null),
            'aktif' => true
        ];
    }

    private function ondalik(
        ?float $sayi,
        int $basamak
    ): ?string {

        if ($sayi === null) {
            return null;
        }

        if (
            !is_finite($sayi) ||
            $sayi < 0 ||
            $sayi >= 1000000000 ||
            round($sayi, $basamak) !== $sayi
        ) {
            throw new RuntimeException(
                'Sayısal değer güvenli aktarım sınırına uygun değil.'
            );
        }

        return number_format(
            $sayi,
            $basamak,
            '.',
            ''
        );
    }

    private function urunKurallari(): array
    {
        return [
            'stok_kodu' =>
                'required|string|max:50|unique:uruns,stok_kodu',

            'urun_adi' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'birim' => 'required|string|max:30',
            'birim_cevrim' => 'nullable|string|max:100',

            'alis_fiyati' =>
                'nullable|numeric|min:0|decimal:0,2',

            'satis_fiyati' =>
                'nullable|numeric|min:0|decimal:0,2',

            'kdv_orani' =>
                'required|numeric|min:0|max:100|decimal:0,2',

            'kritik_stok' =>
                'nullable|numeric|min:0|decimal:0,3',

            'barkod' => 'nullable|string|max:50',
            'tedarikci' => 'nullable|string|max:255',
            'aktif' => 'required|boolean'
        ];
    }

    private function cariKurallari(): array
    {
        return [
            'cari_kodu' =>
                'required|string|max:50|unique:caris,cari_kodu',

            'unvan' => 'required|string|max:255',

            'cari_tipi' =>
                'required|in:musteri,tedarikci,her_ikisi',

            'vergi_no' => [
                'nullable',
                'regex:/^\d{10,11}$/'
            ],

            'vergi_dairesi' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'il' => 'nullable|string|max:100',
            'ilce' => 'nullable|string|max:100',

            'son_islem_tarihi' =>
                'nullable|date_format:Y-m-d',

            'satisci' => 'nullable|string|max:255',
            'notlar' => 'nullable|string|max:16000',
            'aktif' => 'required|boolean'
        ];
    }

    public function aktar(array $sayfalar): array
    {
        return DB::transaction(function () use ($sayfalar) {

            $hazir = $this->hazirla($sayfalar);

            $urunSayisi = 0;
            $cariSayisi = 0;

            foreach ($hazir['urunler'] as $veri) {

                Urun::create($veri);

                $urunSayisi++;
            }

            foreach ($hazir['cariler'] as $veri) {

                Cari::create($veri);

                $cariSayisi++;
            }

            return [
                'urun' => $urunSayisi,
                'cari' => $cariSayisi,
                'toplam' => $urunSayisi + $cariSayisi,
                'atlanan' => count($hazir['atlananlar']),
                'atlananlar' => $hazir['atlananlar']
            ];
        });
    }
}