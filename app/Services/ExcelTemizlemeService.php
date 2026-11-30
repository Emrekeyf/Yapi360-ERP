<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Shared\Date;
use DateTimeImmutable;
use InvalidArgumentException;

class ExcelTemizlemeService
{
    public function metin($deger): ?string
    {
        if ($deger === null) {
            return null;
        }

        $deger = trim((string) $deger);

        return $deger === '' ? null : $deger;
    }

    public function anahtar($deger): string
    {
        $deger = strtr(trim((string) $deger), [
            'İ' => 'i',
            'I' => 'i',
            'ı' => 'i',
            'ş' => 's',
            'Ş' => 's',
            'ğ' => 'g',
            'Ğ' => 'g',
            'ü' => 'u',
            'Ü' => 'u',
            'ö' => 'o',
            'Ö' => 'o',
            'ç' => 'c',
            'Ç' => 'c'
        ]);

        return mb_strtolower($deger, 'UTF-8');
    }

    public function sayi($deger): ?float
    {
        if ($this->metin($deger) === null) {
            return null;
        }

        if (is_int($deger) || is_float($deger)) {
            if (!is_finite((float) $deger)) {
                throw new InvalidArgumentException('Geçersiz sayı.');
            }

            return (float) $deger;
        }

        $s = trim((string) $deger);

        $s = str_replace(
            ["\xc2\xa0", "\xe2\x80\xaf", '−'],
            [' ', ' ', '-'],
            $s
        );

        $anahtar = $this->anahtar($s);

        if (in_array($anahtar, ['-', 'sorulacak'], true)) {
            return null;
        }

        $carpan = 1;

        if (preg_match('/\s*bin$/iu', $s)) {
            $carpan = 1000;
            $s = preg_replace('/\s*bin$/iu', '', $s);
        }

        $s = preg_replace(
            '/^(₺|tl|try)\s*|\s*(₺|tl|try)$/iu',
            '',
            $s
        );

        $s = trim($s);

        // Türkçe biçim: 150.000,50
        if (preg_match('/^-?\d{1,3}(\.\d{3})+,\d+$/', $s)) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);

        // Binlik ayraçlı tam sayı: 150.000
        } elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $s)) {
            $s = str_replace('.', '', $s);

        // Türkçe ondalık: 144,05
        } elseif (preg_match('/^-?\d+,\d+$/', $s)) {
            $s = str_replace(',', '.', $s);

        // Ondalık noktalı: 115101.47
        } elseif (!preg_match('/^-?\d+(\.\d+)?$/', $s)) {
            throw new InvalidArgumentException(
                'Geçersiz sayı: '.$deger
            );
        }

        $sonuc = (float) $s * $carpan;

        if (!is_finite($sonuc)) {
            throw new InvalidArgumentException('Geçersiz sayı.');
        }

        return $sonuc;
    }

    public function urunFiyati($deger, $kdvOrani = null): ?float
    {
        if ($this->metin($deger) === null) {
            return null;
        }

        $metin = trim((string) $deger);
        $anahtar = $this->anahtar($metin);

        $kdvDahil = (bool) preg_match(
            '/\bkdv\s*dahil\b/iu',
            $anahtar
        );

        // Sondaki açıklamayı, parantezli veya parantezsiz temizle.
        // Örnek: 144,05 (kdv hariç) -> 144,05
        $metin = preg_replace(
            '/\s*\(?\s*(?:\+\s*kdv|kdv\s*(?:hariç|haric|dahil))\s*\)?\s*$/iu',
            '',
            $metin
        );

        $fiyat = $this->sayi(trim($metin));

        if ($fiyat === null || !$kdvDahil) {
            return $fiyat;
        }

        $oran = $this->kdv($kdvOrani);

        if ($oran === null) {
            throw new InvalidArgumentException(
                'KDV dahil fiyatın netleştirilmesi için KDV oranı gerekli.'
            );
        }

        if ($oran >= 100) {
            throw new InvalidArgumentException(
                'KDV oranı 100 veya daha düşük olmalıdır.'
            );
        }

        return round($fiyat / (1 + ($oran / 100)), 2);
    }

    public function riskLimiti($deger): ?float
    {
        if ($this->metin($deger) === null) {
            return null;
        }

        $s = $this->anahtar($deger);

        if ($s === 'limitsiz') {
            return null;
        }

        $s = preg_replace(
            '/^(₺|tl|try)\s*|\s*(₺|tl|try)$/u',
            '',
            $s
        );

        return $this->sayi(trim($s));
    }

    public function cariTipi($deger): ?string
    {
        return match ($this->anahtar($deger)) {
            'm', 'musteri' => 'musteri',
            't', 'tedarikci' => 'tedarikci',
            'her ikisi', 'her_ikisi' => 'her_ikisi',
            default => null
        };
    }

    public function doviz($deger): ?string
    {
        return match ($this->anahtar($deger)) {
            'tl', 'try', '₺' => 'TRY',
            'eur', 'euro', '€' => 'EUR',
            'usd', 'dolar', '$' => 'USD',
            'gbp', 'sterlin', '£' => 'GBP',
            default => null
        };
    }

    public function bakiyeYonu($deger): ?string
    {
        return match ($this->anahtar($deger)) {
            'b', 'borc', 'borclu' => 'B',
            'a', 'alacak', 'alacakli' => 'A',
            default => null
        };
    }

    public function birim($deger): ?string
    {
        return match ($this->anahtar($deger)) {
            'adt', 'ad.', 'ad', 'adet' => 'Adet',
            'trb', 'torba' => 'Torba',
            'kg', 'kilo', 'kilogram' => 'Kg',
            'ton' => 'Ton',
            'mt', 'm', 'metre' => 'Metre',
            'm2', 'm²', 'metrekare' => 'm²',
            'm3', 'm³', 'metrekup' => 'm³',
            'lt', 'litre', 'l' => 'Litre',
            'pkt', 'pk', 'paket' => 'Paket',
            'kt', 'kutu' => 'Kutu',
            'kova' => 'Kova',
            'rulo' => 'Rulo',
            'koli' => 'Koli',
            default => null
        };
    }

    public function kdv($deger): ?float
    {
        if ($this->metin($deger) === null) {
            return null;
        }

        $s = trim((string) $deger);
        $yuzde = str_contains($s, '%');
        $s = str_replace('%', '', $s);

        $oran = $this->sayi($s);

        if ($oran === null) {
            return null;
        }

        if (!$yuzde && $oran > 0 && $oran < 1) {
            $oran *= 100;
        }

        if ($oran < 0 || $oran > 100) {
            throw new InvalidArgumentException(
                'Geçersiz KDV oranı.'
            );
        }

        return $oran;
    }

    public function tarih($deger): ?string
    {
        if ($this->metin($deger) === null) {
            return null;
        }

        if (is_numeric($deger)) {
            if ($deger >= 1 && $deger <= 2958465) {
                return Date::excelToDateTimeObject(
                    (float) $deger
                )->format('Y-m-d');
            }

            return null;
        }

        $s = trim((string) $deger);

        $formatlar = [
            'Y-m-d',
            'd.m.Y',
            'd/m/Y',
            'd-m-Y',
            'd/m/y',
            'd.m.y',
            'd-m-y'
        ];

        foreach ($formatlar as $format) {
            $tarih = DateTimeImmutable::createFromFormat(
                '!'.$format,
                $s
            );

            $hatalar = DateTimeImmutable::getLastErrors();

            if (
                $tarih &&
                (
                    $hatalar === false ||
                    (
                        $hatalar['warning_count'] === 0 &&
                        $hatalar['error_count'] === 0
                    )
                )
            ) {
                return $tarih->format('Y-m-d');
            }
        }

        return null;
    }
}
