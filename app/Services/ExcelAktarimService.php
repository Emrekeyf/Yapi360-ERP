<?php

namespace App\Services;

use App\Models\Urun;
use App\Models\Cari;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use InvalidArgumentException;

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
            'duzeltilenler' => [],
            'aktarilmayanlar' => [],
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
                        'hatalar' => $hatalar,
                    ];

                    continue;
                }

                $v = $hamKayitlar[$satir] ?? [];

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
                            implode(' | ', $validator->errors()->all())
                        );
                    }

                    $degisiklikler = $cariMi
                        ? $this->cariDegisiklikleri($v, $veri)
                        : $this->urunDegisiklikleri($v, $veri);

                    if (!empty($degisiklikler)) {
                        $sonuc['duzeltilenler'][] = [
                            'sayfa' => $ad,
                            'satir' => $satir,
                            'kod' => $kayit['kod'],
                            'isim' => $kayit['isim'],
                            'degisiklikler' => $degisiklikler,
                        ];
                    }

                    $aktarilmayanlar = $cariMi
                        ? $this->cariAktarilmayanlar($v)
                        : $this->urunAktarilmayanlar($v);

                    foreach ($aktarilmayanlar as $alan) {
                        $sonuc['aktarilmayanlar'][] = [
                            'sayfa' => $ad,
                            'satir' => $satir,
                            'kod' => $kayit['kod'],
                            'isim' => $kayit['isim'],
                            'alan' => $alan['alan'],
                            'deger' => $alan['deger'],
                            'neden' => $alan['neden'],
                        ];
                    }

                    $anahtar = $cariMi ? 'cariler' : 'urunler';
                    $sonuc[$anahtar][] = $veri;

                } catch (
                    InvalidArgumentException |
                    RuntimeException $e
                ) {
                    $sonuc['atlananlar'][] = [
                        'sayfa' => $ad,
                        'satir' => $satir,
                        'kod' => $kayit['kod'],
                        'isim' => $kayit['isim'],
                        'hatalar' => [$e->getMessage()],
                    ];
                }
            }
        }

        return $sonuc;
    }

    private function urunHazirla(array $v): array
    {
        $t = $this->temizleme;
        $kdv = $t->kdv($v[7] ?? null);

        $satisFiyati = $t->urunFiyati(
            $v[6] ?? null,
            $kdv
        );

        return [
            'stok_kodu' => $t->metin($v[0] ?? null),
            'urun_adi' => $t->metin($v[1] ?? null),
            'kategori' => $t->metin($v[2] ?? null),
            'birim' => $t->birim($v[3] ?? null),
            'birim_cevrim' => $t->metin($v[4] ?? null),

            'alis_fiyati' => $this->ondalik(
                $t->sayi($v[5] ?? null),
                2
            ),

            'satis_fiyati' => $this->ondalik(
                $satisFiyati,
                2
            ),

            'kdv_orani' => $this->ondalik($kdv, 2),

            'kritik_stok' => $this->ondalik(
                $t->sayi($v[10] ?? null),
                3
            ),

            'barkod' => $t->metin($v[11] ?? null),
            'tedarikci' => $t->metin($v[12] ?? null),
            'aktif' => !$this->pasifUrunMu($v[1] ?? null),
        ];
    }

    private function pasifUrunMu($urunAdi): bool
    {
        $isim = $this->temizleme->anahtar($urunAdi);

        return str_contains($isim, 'kullanma') ||
            str_contains($isim, 'satistan kalkti');
    }

    private function cariHazirla(array $v): array
    {
        $t = $this->temizleme;

        $vergi = $t->metin($v[3] ?? null);
        $email = $t->metin($v[6] ?? null);

        if (
            $vergi !== null &&
            !preg_match('/^\d{10,11}$/', $vergi)
        ) {
            $vergi = null;
        }

        if (
            $email !== null &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $email = null;
        }

        $bakiye = $t->sayi($v[10] ?? null);

        return [
            'cari_kodu' => $t->metin($v[0] ?? null),
            'unvan' => $t->metin($v[1] ?? null),
            'cari_tipi' => $t->cariTipi($v[2] ?? null),
            'vergi_no' => $vergi,
            'vergi_dairesi' => $t->metin($v[4] ?? null),
            'telefon' => $t->metin($v[5] ?? null),
            'email' => $email,
            'il' => $t->metin($v[7] ?? null),
            'ilce' => $t->metin($v[8] ?? null),
            'adres' => null,
            'risk_limiti' => null,
            'limitsiz_risk' => false,

            'acilis_bakiyesi' => $this->ondalik(
                $bakiye,
                2
            ),

            'bakiye_yonu' => $t->bakiyeYonu(
                $v[11] ?? null
            ),

            'doviz' => $t->doviz(
                $v[12] ?? null
            ),

            // Kaynak Excel'de açılış bakiye tarihi bulunmuyor.
            'acilis_bakiye_tarihi' => null,

            'son_islem_tarihi' => $t->tarih(
                $v[13] ?? null
            ),

            'satisci' => $t->metin($v[14] ?? null),
            'notlar' => $t->metin($v[15] ?? null),
            'aktif' => true,
        ];
    }

    private function urunDegisiklikleri(
        array $v,
        array $veri
    ): array {
        $alanlar = [
            ['Stok kodu', 0, 'stok_kodu'],
            ['Ürün adı', 1, 'urun_adi'],
            ['Kategori', 2, 'kategori'],
            ['Birim', 3, 'birim'],
            ['Birim çevrim', 4, 'birim_cevrim'],
            ['Alış fiyatı', 5, 'alis_fiyati'],
            ['Satış fiyatı', 6, 'satis_fiyati'],
            ['KDV', 7, 'kdv_orani'],
            ['Kritik stok', 10, 'kritik_stok'],
            ['Barkod', 11, 'barkod'],
            ['Tedarikçi', 12, 'tedarikci'],
        ];

        $degisiklikler = $this->degisiklikleriOlustur(
            $v,
            $veri,
            $alanlar
        );

        $hamSatis = $this->degerMetni($v[6] ?? null);

        if (
            is_string($v[6] ?? null) &&
            preg_match('/kdv\s*dahil/iu', $hamSatis)
        ) {
            $degisiklikler[] = [
                'alan' => 'Satış fiyatı KDV dönüşümü',
                'eski' => $hamSatis,
                'yeni' => ($veri['satis_fiyati'] ?? '(boş)')
                    . ' (KDV hariç)',
            ];
        }

        return $degisiklikler;
    }

    private function cariDegisiklikleri(
        array $v,
        array $veri
    ): array {
        $alanlar = [
            ['Cari kodu', 0, 'cari_kodu'],
            ['Ünvan', 1, 'unvan'],
            ['Cari tipi', 2, 'cari_tipi'],
            ['VKN/TCKN', 3, 'vergi_no'],
            ['Vergi dairesi', 4, 'vergi_dairesi'],
            ['Telefon', 5, 'telefon'],
            ['E-posta', 6, 'email'],
            ['İl', 7, 'il'],
            ['İlçe', 8, 'ilce'],
            ['Açılış bakiyesi', 10, 'acilis_bakiyesi'],
            ['Bakiye yönü', 11, 'bakiye_yonu'],
            ['Döviz', 12, 'doviz'],
            ['Son işlem tarihi', 13, 'son_islem_tarihi'],
            ['Satışçı', 14, 'satisci'],
            ['Not', 15, 'notlar'],
        ];

        return $this->degisiklikleriOlustur(
            $v,
            $veri,
            $alanlar
        );
    }

    private function degisiklikleriOlustur(
        array $ham,
        array $veri,
        array $alanlar
    ): array {
        $degisiklikler = [];

        foreach ($alanlar as [$etiket, $index, $hedefAlan]) {
            $eski = $ham[$index] ?? null;
            $yeni = $veri[$hedefAlan] ?? null;

            $eskiMetin = trim($this->degerMetni($eski));
            $yeniMetin = trim($this->degerMetni($yeni));

            if ($eskiMetin !== $yeniMetin) {
                $degisiklikler[] = [
                    'alan' => $etiket,
                    'eski' => $eskiMetin === '' ? '(boş)' : $eskiMetin,
                    'yeni' => $yeniMetin === '' ? '(boş)' : $yeniMetin,
                ];
            }
        }

        return $degisiklikler;
    }

    private function urunAktarilmayanlar(array $v): array
    {
        $sonuc = [];

        foreach ([
            8 => 'Merkez depo stok miktarı',
            9 => 'OSB depo stok miktarı',
        ] as $index => $alan) {
            $deger = $v[$index] ?? null;

            if ($this->doluVeSifirdanFarkli($deger)) {
                $sonuc[] = [
                    'alan' => $alan,
                    'deger' => $this->degerMetni($deger),
                    'neden' =>
                        'Eski stok bakiyeleri mevcut stok hareketlerine işlenmedi.',
                ];
            }
        }

        return $sonuc;
    }

    private function cariAktarilmayanlar(array $v): array
    {
        $sonuc = [];

        // Açılış bakiyesi, bakiye yönü ve döviz artık aktarılıyor.
        // Risk limiti ise henüz aktarılmıyor.
        $alanlar = [
            9 => 'Risk limiti',
        ];

        foreach ($alanlar as $index => $alan) {
            $deger = $v[$index] ?? null;

            if ($this->doluVeSifirdanFarkli($deger)) {
                $sonuc[] = [
                    'alan' => $alan,
                    'deger' => $this->degerMetni($deger),
                    'neden' =>
                        'Risk limiti bu aktarımda cari kartına işlenmedi.',
                ];
            }
        }

        $vergi = $this->temizleme->metin($v[3] ?? null);

        if (
            $vergi !== null &&
            !preg_match('/^\d{10,11}$/', $vergi)
        ) {
            $sonuc[] = [
                'alan' => 'VKN/TCKN',
                'deger' => $vergi,
                'neden' => 'Biçimi geçersiz olduğu için aktarılmadı.',
            ];
        }

        $email = $this->temizleme->metin($v[6] ?? null);

        if (
            $email !== null &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $sonuc[] = [
                'alan' => 'E-posta',
                'deger' => $email,
                'neden' => 'Biçimi geçersiz olduğu için aktarılmadı.',
            ];
        }

        $tarih = $this->temizleme->metin($v[13] ?? null);

        if (
            $tarih !== null &&
            !$this->temizleme->tarih($v[13])
        ) {
            $sonuc[] = [
                'alan' => 'Son işlem tarihi',
                'deger' => $tarih,
                'neden' => 'Tarih geçersiz olduğu için aktarılmadı.',
            ];
        }

        return $sonuc;
    }

    private function doluVeSifirdanFarkli($deger): bool
    {
        if (
            $deger === null ||
            trim($this->degerMetni($deger)) === ''
        ) {
            return false;
        }

        if (is_numeric($deger) && (float) $deger == 0.0) {
            return false;
        }

        return true;
    }

    private function degerMetni($deger): string
    {
        if ($deger === null) {
            return '';
        }

        if (is_bool($deger)) {
            return $deger ? 'Evet' : 'Hayır';
        }

        if (is_scalar($deger)) {
            return (string) $deger;
        }

        return json_encode(
            $deger,
            JSON_UNESCAPED_UNICODE
        ) ?: '';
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

        return number_format($sayi, $basamak, '.', '');
    }

    private function urunKurallari(): array
    {
        return [
            'stok_kodu' => 'required|string|max:50|unique:uruns,stok_kodu',
            'urun_adi' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'birim' => 'required|string|max:30',
            'birim_cevrim' => 'nullable|string|max:100',
            'alis_fiyati' => 'nullable|numeric|min:0|decimal:0,2',
            'satis_fiyati' => 'nullable|numeric|min:0|decimal:0,2',
            'kdv_orani' => 'required|numeric|min:0|max:100|decimal:0,2',
            'kritik_stok' => 'nullable|numeric|min:0|decimal:0,3',
            'barkod' => 'nullable|string|max:50',
            'tedarikci' => 'nullable|string|max:255',
            'aktif' => 'required|boolean',
        ];
    }

    private function cariKurallari(): array
    {
        return [
            'cari_kodu' => 'required|string|max:50|unique:caris,cari_kodu',
            'unvan' => 'required|string|max:255',
            'cari_tipi' => 'required|in:musteri,tedarikci,her_ikisi',
            'vergi_no' => ['nullable', 'regex:/^\d{10,11}$/'],
            'vergi_dairesi' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'il' => 'nullable|string|max:100',
            'ilce' => 'nullable|string|max:100',
            'risk_limiti' => 'nullable|numeric|min:0|decimal:0,2',
            'acilis_bakiyesi' => 'nullable|numeric|min:0|decimal:0,2',
            'bakiye_yonu' => 'nullable|in:B,A',
            'doviz' => 'nullable|in:TRY,USD,EUR,GBP',
            'acilis_bakiye_tarihi' => 'nullable|date',
            'son_islem_tarihi' => 'nullable|date_format:Y-m-d',
            'satisci' => 'nullable|string|max:255',
            'notlar' => 'nullable|string|max:16000',
            'aktif' => 'required|boolean',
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
                'atlananlar' => $hazir['atlananlar'],
                'duzeltilenler' => $hazir['duzeltilenler'],
                'aktarilmayanlar' => $hazir['aktarilmayanlar'],
            ];
        });
    }
}
