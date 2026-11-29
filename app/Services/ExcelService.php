<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use RuntimeException;

class ExcelService
{
    public function oku(string $dosyaYolu): array
    {
        $reader = new Xlsx();

        $reader->setReadDataOnly(false);

        $bilgiler = $reader->listWorksheetInfo($dosyaYolu);

        if (count($bilgiler) > 10) {
            throw new RuntimeException(
                'Excel sayfa sayisi siniri asildi.'
            );
        }

        foreach ($bilgiler as $bilgi) {

            if (
                $bilgi['totalRows'] > 10000 ||
                $bilgi['totalColumns'] > 50
            ) {
                throw new RuntimeException(
                    'Excel boyut siniri asildi.'
                );
            }
        }

        $excel = $reader->load($dosyaYolu);

        $sonuc = [];

        try {

            foreach ($excel->getWorksheetIterator() as $sayfa) {

                $satirSayisi = $sayfa->getHighestDataRow();

                $sutunSayisi = Coordinate::columnIndexFromString(
                    $sayfa->getHighestDataColumn()
                );

                if (
                    $satirSayisi > 10000 ||
                    $sutunSayisi > 50
                ) {
                    throw new RuntimeException(
                        'Excel sayfasi desteklenen siniri asiyor.'
                    );
                }

                $satirlar = [];

                for ($i = 1; $i <= $satirSayisi; $i++) {

                    $satir = [];

                    for ($j = 1; $j <= $sutunSayisi; $j++) {

                        $adres =
                            Coordinate::stringFromColumnIndex($j)
                            .$i;

                        $hucre = $sayfa->getCell($adres);

                        if (
                            $hucre->getDataType() ===
                            DataType::TYPE_FORMULA
                        ) {
                            throw new RuntimeException(
                                'Formul iceren hucre: '.
                                $sayfa->getTitle().'!'.$adres
                            );
                        }

                        $deger = $hucre->getValue();

                        // Bicimlendirilmis metni duz metne cevir.
                        if ($deger instanceof RichText) {

                            $deger = $deger->getPlainText();
                        }

                        if (
                            $deger !== null &&
                            !is_scalar($deger)
                        ) {
                            throw new RuntimeException(
                                'Desteklenmeyen hucre: '.
                                $sayfa->getTitle().'!'.$adres.
                                ' - Tur: '.get_debug_type($deger)
                            );
                        }

                        $satir[] = $deger;
                    }

                    $satirlar[] = $satir;
                }

                $basliklar = array_shift($satirlar) ?? [];

                $kayitlar = [];

                foreach ($satirlar as $index => $satir) {

                    $dolu = array_filter(
                        $satir,
                        fn($deger) =>
                            $deger !== null &&
                            trim((string) $deger) !== ''
                    );

                    if (empty($dolu)) {
                        continue;
                    }

                    $kayitlar[] = [
                        'satir_no' => $index + 2,
                        'veriler' => $satir
                    ];
                }

                $sonuc[] = [
                    'sayfa' => $sayfa->getTitle(),
                    'basliklar' => $basliklar,
                    'kayit_sayisi' => count($kayitlar),
                    'kayitlar' => $kayitlar
                ];
            }

            $sayfaAdlari = array_column($sonuc, 'sayfa');

            foreach (['Cariler', 'Ürünler'] as $zorunlu) {

                if (!in_array($zorunlu, $sayfaAdlari, true)) {

                    throw new RuntimeException(
                        'Eksik Excel sayfasi: '.$zorunlu
                    );
                }
            }

            return $sonuc;

        } finally {

            $excel->disconnectWorksheets();
        }
    }
}