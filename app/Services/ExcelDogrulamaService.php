<?php

namespace App\Services;

use App\Models\Cari;
use App\Models\Urun;
use InvalidArgumentException;

class ExcelDogrulamaService
{
    public function __construct(
        protected ExcelTemizlemeService $temizleme
    ) {}

    public function kontrol(array $sayfalar): array
    {
        $sonuclar = [];

        $beklenenBasliklar = [
            'Cariler' => [
                'Cari Kodu', 'Ünvan', 'Tipi',
                'VKN / TCKN', 'Vergi Dairesi',
                'Telefon', 'E-posta', 'İl', 'İlçe',
                'Risk Limiti', 'Açılış Bakiyesi',
                'B/A', 'Döviz', 'Son İşlem Tarihi',
                'Satışçı', 'Not'
            ],
            'Ürünler' => [
                'Stok Kodu', 'Ürün Adı', 'Kategori',
                'Birim', 'Birim Çevrim',
                'Alış Fiyatı', 'Satış Fiyatı',
                'KDV', 'Merkez Depo', 'OSB Depo',
                'Kritik Stok', 'Barkod', 'Tedarikçi'
            ]
        ];

        foreach ($sayfalar as $sayfa) {

            $ad = $sayfa['sayfa'];

            if (!isset($beklenenBasliklar[$ad])) {
                continue;
            }

            $basliklar = array_map(
                fn($b) => $this->temizleme->anahtar($b),
                $sayfa['basliklar']
            );

            $beklenen = array_map(
                fn($b) => $this->temizleme->anahtar($b),
                $beklenenBasliklar[$ad]
            );

            if ($basliklar !== $beklenen) {
                throw new InvalidArgumentException(
                    $ad.' sayfasının sütun başlıkları uyumsuz.'
                );
            }

            $cariMi = $ad === 'Cariler';

            $kodlar = [];

            foreach ($sayfa['kayitlar'] as $kayit) {

                $kod = $this->temizleme->anahtar(
                    $kayit['veriler'][0] ?? null
                );

                if ($kod !== '') {
                    $kodlar[$kod] = ($kodlar[$kod] ?? 0) + 1;
                }
            }

            $rapor = [
                'sayfa' => $ad,
                'toplam' => count($sayfa['kayitlar']),
                'sorunsuz' => 0,
                'hatali' => 0,
                'uyarili' => 0,
                'kayitlar' => []
            ];

            foreach ($sayfa['kayitlar'] as $kayit) {

                $v = $kayit['veriler'];

                $hatalar = [];
                $uyarilar = [];

                $kod = $this->temizleme->metin(
                    $v[0] ?? null
                );

                $isim = $this->temizleme->metin(
                    $v[1] ?? null
                );

                if ($kod === null) {
                    $hatalar[] = 'Kod eksik.';
                }

                if ($isim === null) {
                    $hatalar[] = 'Ürün adı veya ünvan eksik.';
                }

                if ($kod !== null) {

                    if (mb_strlen($kod) > 50) {
                        $hatalar[] = 'Kod 50 karakteri aşamaz.';
                    }

                    $anahtar = $this->temizleme->anahtar($kod);

                    if (($kodlar[$anahtar] ?? 0) > 1) {
                        $hatalar[] = 'Excel içinde mükerrer kod.';
                    }

                    $mevcut = $cariMi
                        ? Cari::where('cari_kodu', $kod)->exists()
                        : Urun::where('stok_kodu', $kod)->exists();

                    if ($mevcut) {
                        $hatalar[] = 'Kod veritabanında mevcut.';
                    }
                }

                if ($isim !== null && mb_strlen($isim) > 255) {
                    $hatalar[] = 'İsim 255 karakteri aşamaz.';
                }

                if ($cariMi) {

                    if (!$this->temizleme->cariTipi(
                        $v[2] ?? null
                    )) {
                        $hatalar[] = 'Cari tipi geçersiz.';
                    }

                    $vergi = $this->temizleme->metin(
                        $v[3] ?? null
                    );

                    if (
                        $vergi !== null &&
                        !preg_match('/^\d{10,11}$/', $vergi)
                    ) {
                        $hatalar[] = 'VKN/TCKN biçimi geçersiz.';
                    }

                    $email = $this->temizleme->metin(
                        $v[6] ?? null
                    );

                    if (
                        $email !== null &&
                        !filter_var($email, FILTER_VALIDATE_EMAIL)
                    ) {
                        $hatalar[] = 'E-posta geçersiz.';
                    }

                    try {

                        $risk = $this->temizleme->riskLimiti(
                            $v[9] ?? null
                        );

                        if ($risk !== null) {
                            $this->sinirKontrol(
                                $risk,
                                'Risk limiti',
                                2,
                                $hatalar
                            );
                        }

                    } catch (InvalidArgumentException $e) {

                        $hatalar[] =
                            'Risk limiti: '.$e->getMessage();
                    }

                    $bakiye = $this->sayiKontrol(
                        $v[10] ?? null,
                        'Açılış bakiyesi',
                        $hatalar
                    );

                    if ($bakiye !== null) {

                        if (!$this->temizleme->bakiyeYonu(
                            $v[11] ?? null
                        )) {
                            $hatalar[] = 'Bakiye yönü belirsiz.';
                        }

                        if (!$this->temizleme->doviz(
                            $v[12] ?? null
                        )) {
                            $hatalar[] = 'Döviz bilgisi belirsiz.';
                        }
                    }

                    if (
                        $this->temizleme->metin(
                            $v[13] ?? null
                        ) !== null &&
                        !$this->temizleme->tarih($v[13])
                    ) {
                        $hatalar[] = 'Son işlem tarihi geçersiz.';
                    }

                    $alanlar = [
                        4 => ['Vergi dairesi', 255],
                        5 => ['Telefon', 30],
                        6 => ['E-posta', 255],
                        7 => ['İl', 100],
                        8 => ['İlçe', 100],
                        14 => ['Satışçı', 255]
                    ];

                } else {

                    if (!$this->temizleme->birim(
                        $v[3] ?? null
                    )) {
                        $hatalar[] = 'Birim tanınamadı.';
                    }

                    $isimAnahtar = $this->temizleme->anahtar(
                        $isim
                    );

                    if (
                        str_contains($isimAnahtar, 'kullanma') ||
                        str_contains($isimAnahtar, 'satistan kalkti')
                    ) {
                        $hatalar[] =
                            'Ürün satış durumu incelenmeli.';
                    }

                    $this->sayiKontrol(
                        $v[5] ?? null,
                        'Alış fiyatı',
                        $hatalar
                    );

                    $satisFiyati = $v[6] ?? null;

                    if (is_string($satisFiyati)) {

                        $satisFiyati = preg_replace(
                            '/\s*(?:\+\s*kdv|\(?kdv\s+hariç\)?)\s*$/iu',
                            '',
                            $satisFiyati
                        );
                    }

                    $this->sayiKontrol(
                        $satisFiyati,
                        'Satış fiyatı',
                        $hatalar
                    );

                    try {

                        $kdv = $this->temizleme->kdv(
                            $v[7] ?? null
                        );

                        if ($kdv === null) {

                            $hatalar[] = 'KDV bilgisi eksik.';

                        } else {

                            $this->sinirKontrol(
                                $kdv,
                                'KDV',
                                2,
                                $hatalar
                            );
                        }

                    } catch (InvalidArgumentException $e) {

                        $hatalar[] = 'KDV geçersiz.';
                    }

                    // Eski depo stokları ayrı kontrol edilir.

                    $this->sayiKontrol(
                        $v[8] ?? null,
                        'Merkez depo stoku',
                        $uyarilar,
                        3
                    );

                    $this->sayiKontrol(
                        $v[9] ?? null,
                        'OSB depo stoku',
                        $uyarilar,
                        3
                    );

                    $this->sayiKontrol(
                        $v[10] ?? null,
                        'Kritik stok',
                        $hatalar,
                        3
                    );

                    $alanlar = [
                        2 => ['Kategori', 100],
                        4 => ['Birim çevrim', 100],
                        11 => ['Barkod', 50],
                        12 => ['Tedarikçi', 255]
                    ];
                }

                foreach ($alanlar as $index => $bilgi) {

                    $deger = $this->temizleme->metin(
                        $v[$index] ?? null
                    );

                    if (
                        $deger !== null &&
                        mb_strlen($deger) > $bilgi[1]
                    ) {
                        $hatalar[] =
                            $bilgi[0].' '.$bilgi[1].
                            ' karakteri aşamaz.';
                    }
                }

                if (empty($hatalar)) {
                    $rapor['sorunsuz']++;
                } else {
                    $rapor['hatali']++;
                }

                if (!empty($uyarilar)) {
                    $rapor['uyarili']++;
                }

                $rapor['kayitlar'][] = [
                    'satir_no' => $kayit['satir_no'],
                    'kod' => $kod,
                    'isim' => $isim,
                    'hatalar' => $hatalar,
                    'uyarilar' => $uyarilar
                ];
            }

            $sonuclar[] = $rapor;
        }

        return $sonuclar;
    }

    private function sayiKontrol(
        $deger,
        string $alan,
        array &$hatalar,
        int $basamak = 2
    ): ?float {

        try {

            $sayi = $this->temizleme->sayi($deger);

            if ($sayi !== null) {

                $this->sinirKontrol(
                    $sayi,
                    $alan,
                    $basamak,
                    $hatalar
                );
            }

            return $sayi;

        } catch (InvalidArgumentException $e) {

            $hatalar[] =
                $alan.': '.$e->getMessage();

            return null;
        }
    }

    private function sinirKontrol(
        float $sayi,
        string $alan,
        int $basamak,
        array &$hatalar
    ): void {

        if (!is_finite($sayi)) {

            $hatalar[] = $alan.' geçersiz.';
            return;
        }

        if ($sayi < 0) {
            $hatalar[] = $alan.' negatif olamaz.';
        }

        if ($sayi >= 1000000000000) {
            $hatalar[] =
                $alan.' güvenli analiz sınırını aşıyor.';
        }

        if (round($sayi, $basamak) !== $sayi) {

            $hatalar[] =
                $alan.' en fazla '.$basamak.
                ' ondalık basamak içerebilir.';
        }
    }
}