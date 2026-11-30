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
                'excel_mukerrer' => 0,
                'veritabaninda_mevcut' => 0,
                'diger_hata' => 0,
                'kayitlar' => []
            ];

            foreach ($sayfa['kayitlar'] as $kayit) {
                $v = $kayit['veriler'];
                $hatalar = [];
                $uyarilar = [];

                $excelMukkerrer = false;
                $veritabanindaMevcut = false;

                $kod = $this->temizleme->metin($v[0] ?? null);
                $isim = $this->temizleme->metin($v[1] ?? null);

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
                        $excelMukkerrer = true;
                        $hatalar[] = 'Excel içinde mükerrer kod.';
                    }

                    $mevcut = $cariMi
                        ? Cari::where('cari_kodu', $kod)->exists()
                        : Urun::where('stok_kodu', $kod)->exists();

                    if ($mevcut) {
                        $veritabanindaMevcut = true;
                        $hatalar[] = 'Kod veritabanında mevcut.';
                    }
                }

                if ($isim !== null && mb_strlen($isim) > 255) {
                    $hatalar[] = 'İsim 255 karakteri aşamaz.';
                }

                if ($cariMi) {
                    if (!$this->temizleme->cariTipi($v[2] ?? null)) {
                        $hatalar[] = 'Cari tipi geçersiz.';
                    }

                    $vergi = $this->temizleme->metin($v[3] ?? null);

                    if (
                        $vergi !== null &&
                        !preg_match('/^\d{10,11}$/', $vergi)
                    ) {
                        $uyarilar[] =
                            'VKN/TCKN geçersiz; bu alan aktarılmayacak.';
                    }

                    $email = $this->temizleme->metin($v[6] ?? null);

                    if (
                        $email !== null &&
                        !filter_var($email, FILTER_VALIDATE_EMAIL)
                    ) {
                        $uyarilar[] =
                            'E-posta geçersiz; bu alan aktarılmayacak.';
                    }

                    // Açılış bakiyesi doğrulanır.
                    // Mevcut carilerin üzerine otomatik yazılmaz.
                    try {
                        $bakiye = $this->temizleme->sayi($v[10] ?? null);

                        if ($bakiye !== null) {
                            $this->sinirKontrol(
                                $bakiye,
                                'Açılış bakiyesi',
                                2,
                                $hatalar
                            );

                            if ($bakiye > 0) {
                                if (!$this->temizleme->bakiyeYonu($v[11] ?? null)) {
                                    $hatalar[] =
                                        'Açılış bakiyesi için B/A yönü gerekli.';
                                }

                                if (!$this->temizleme->doviz($v[12] ?? null)) {
                                    $hatalar[] =
                                        'Açılış bakiyesi için döviz bilgisi gerekli.';
                                }
                            }
                        }
                    } catch (InvalidArgumentException $e) {
                        $hatalar[] =
                            'Açılış bakiyesi: '.$e->getMessage();
                    }

                    if ($this->temizleme->metin($v[9] ?? null) !== null) {
                        $uyarilar[] =
                            'Risk limiti bu aktarımda kaydedilmeyecek.';
                    }

                    if (
                        $this->temizleme->metin($v[13] ?? null) !== null &&
                        !$this->temizleme->tarih($v[13])
                    ) {
                        $uyarilar[] =
                            'Son işlem tarihi geçersiz; tarih aktarılmayacak.';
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
                    if (!$this->temizleme->birim($v[3] ?? null)) {
                        $hatalar[] = 'Birim tanınamadı.';
                    }

                    $isimAnahtar = $this->temizleme->anahtar($isim);

                    if (
                        str_contains($isimAnahtar, 'kullanma') ||
                        str_contains($isimAnahtar, 'satistan kalkti')
                    ) {
                        $uyarilar[] =
                            'Ürün satıştan kalkmış veya kullanılmamalı olarak işaretli.';
                    }

                    $this->sayiKontrol(
                        $v[5] ?? null,
                        'Alış fiyatı',
                        $hatalar
                    );

                    $kdv = null;

                    try {
                        $kdv = $this->temizleme->kdv($v[7] ?? null);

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

                    try {
                        $this->temizleme->urunFiyati(
                            $v[6] ?? null,
                            $kdv
                        );
                    } catch (InvalidArgumentException $e) {
                        $hatalar[] = 'Satış fiyatı: '.$e->getMessage();
                    }

                    // Eski stoklar aktarılmayacak.
                    // Belirsiz stok değerleri bilgilendirme olarak raporlanır.
                    foreach ([
                        8 => 'Merkez depo stoku',
                        9 => 'OSB depo stoku'
                    ] as $index => $alan) {
                        $deger = $this->temizleme->metin(
                            $v[$index] ?? null
                        );

                        if ($deger !== null) {
                            try {
                                $stok = $this->temizleme->sayi($v[$index]);

                                if ($stok !== null && $stok < 0) {
                                    $uyarilar[] =
                                        $alan.' negatif; eski stok aktarılmayacak.';
                                }
                            } catch (InvalidArgumentException $e) {
                                $uyarilar[] =
                                    $alan.' belirsiz; eski stok aktarılmayacak.';
                            }
                        }
                    }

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

                $digerHatalar = array_values(array_diff(
                    $hatalar,
                    [
                        'Excel içinde mükerrer kod.',
                        'Kod veritabanında mevcut.'
                    ]
                ));

                if ($excelMukkerrer) {
                    $rapor['excel_mukerrer']++;
                }

                if ($veritabanindaMevcut) {
                    $rapor['veritabaninda_mevcut']++;
                }

                if (!empty($digerHatalar)) {
                    $rapor['diger_hata']++;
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
                    'uyarilar' => $uyarilar,
                    'durumlar' => [
                        'excel_mukerrer' => $excelMukkerrer,
                        'veritabaninda_mevcut' => $veritabanindaMevcut,
                        'diger_hatalar' => $digerHatalar
                    ]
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
            $hatalar[] = $alan.': '.$e->getMessage();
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
