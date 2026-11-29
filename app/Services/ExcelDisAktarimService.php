<?php

namespace App\Services;

use App\Models\Urun;
use App\Models\Cari;
use App\Models\Depo;
use App\Models\Stok;
use App\Models\StokHareketi;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExcelDisAktarimService
{
    public function olustur(string $tur = 'tumu'): Spreadsheet
    {
        $excel = new Spreadsheet();

        $excel->getProperties()
            ->setCreator('Yapi360 ERP')
            ->setTitle('Yapi360 ERP Veri Raporu')
            ->setDescription('ERP dis aktarim raporu');

        $excel->removeSheetByIndex(0);

        if ($tur === 'tumu' || $tur === 'urunler') {
            $this->urunler($excel);
        }

        if ($tur === 'tumu' || $tur === 'cariler') {
            $this->cariler($excel);
        }

        if ($tur === 'tumu' || $tur === 'depolar') {
            $this->depolar($excel);
        }

        if ($tur === 'tumu' || $tur === 'stoklar') {
            $this->stoklar($excel);
        }

        if ($tur === 'tumu' || $tur === 'hareketler') {
            $this->hareketler($excel);
        }

        if ($excel->getSheetCount() === 0) {
            throw new \InvalidArgumentException(
                'Gecersiz rapor turu.'
            );
        }

        $excel->setActiveSheetIndex(0);

        return $excel;
    }

    private function sayfa(
        Spreadsheet $excel,
        string $ad,
        array $basliklar
    ): Worksheet {

        $sayfa = new Worksheet($excel, $ad);

        $excel->addSheet($sayfa);

        $sayfa->fromArray($basliklar, null, 'A1');

        $son = Coordinate::stringFromColumnIndex(
            count($basliklar)
        );

        $sayfa->getStyle('A1:'.$son.'1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '17365D']
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        $sayfa->getRowDimension(1)->setRowHeight(28);

        $sayfa->freezePane('A2');

        return $sayfa;
    }

    private function satir(
        Worksheet $sayfa,
        int $satir,
        array $veriler
    ): void {

        foreach ($veriler as $i => $deger) {

            if ($deger === null) {
                continue;
            }

            $hucre = Coordinate::stringFromColumnIndex(
                $i + 1
            ).$satir;

            if (is_int($deger) || is_float($deger)) {

                $sayfa->setCellValueExplicit(
                    $hucre,
                    $deger,
                    DataType::TYPE_NUMERIC
                );

            } else {

                $sayfa->setCellValueExplicit(
                    $hucre,
                    (string) $deger,
                    DataType::TYPE_STRING
                );
            }
        }
    }

    private function bicimlendir(
        Worksheet $sayfa
    ): void {

        $sonSutun = $sayfa->getHighestColumn();

        $sonSatir = $sayfa->getHighestRow();

        $sayfa->setAutoFilter(
            'A1:'.$sonSutun.$sonSatir
        );

        $sutunSayisi = Coordinate::columnIndexFromString(
            $sonSutun
        );

        for ($i = 1; $i <= $sutunSayisi; $i++) {

            $sutun = Coordinate::stringFromColumnIndex($i);

            $sayfa->getColumnDimension($sutun)
                ->setAutoSize(true);
        }
    }

    private function sayi($deger): ?float
    {
        return $deger === null
            ? null
            : (float) $deger;
    }

    private function urunler(Spreadsheet $excel): void
    {
        $sayfa = $this->sayfa($excel, 'Ürünler', [
            'ID',
            'Stok Kodu',
            'Ürün Adı',
            'Kategori',
            'Birim',
            'Birim Çevrim',
            'Alış Fiyatı',
            'Satış Fiyatı',
            'KDV (%)',
            'Kritik Stok',
            'Toplam Stok',
            'Barkod',
            'Tedarikçi',
            'Durum'
        ]);

        $satir = 2;

        foreach (
            Urun::withSum('stoklar', 'miktar')
                ->orderBy('id')->get() as $u
        ) {

            $this->satir($sayfa, $satir++, [
                $u->id,
                $u->stok_kodu,
                $u->urun_adi,
                $u->kategori,
                $u->birim,
                $u->birim_cevrim,
                $this->sayi($u->alis_fiyati),
                $this->sayi($u->satis_fiyati),
                $this->sayi($u->kdv_orani),
                $this->sayi($u->kritik_stok),
                (float) ($u->stoklar_sum_miktar ?? 0),
                $u->barkod,
                $u->tedarikci,
                $u->aktif ? 'Aktif' : 'Pasif'
            ]);
        }

        $this->bicimlendir($sayfa);
    }

    private function cariler(Spreadsheet $excel): void
    {
        $sayfa = $this->sayfa($excel, 'Cariler', [
            'ID',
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
            'Açılış Tarihi',
            'Son İşlem Tarihi',
            'Satışçı',
            'Notlar',
            'Durum'
        ]);

        $satir = 2;

        foreach (Cari::orderBy('id')->get() as $c) {

            $tip = match ($c->cari_tipi) {
                'musteri' => 'Müşteri',
                'tedarikci' => 'Tedarikçi',
                'her_ikisi' => 'Her İkisi',
                default => $c->cari_tipi
            };

            $this->satir($sayfa, $satir++, [
                $c->id,
                $c->cari_kodu,
                $c->unvan,
                $tip,
                $c->vergi_no,
                $c->vergi_dairesi,
                $c->telefon,
                $c->email,
                $c->il,
                $c->ilce,
                $c->adres,
                $this->sayi($c->risk_limiti),
                $c->limitsiz_risk ? 'Evet' : 'Hayır',
                $this->sayi($c->acilis_bakiyesi),
                $c->bakiye_yonu,
                $c->doviz,
                $c->acilis_bakiye_tarihi?->format('d.m.Y'),
                $c->son_islem_tarihi?->format('d.m.Y'),
                $c->satisci,
                $c->notlar,
                $c->aktif ? 'Aktif' : 'Pasif'
            ]);
        }

        $this->bicimlendir($sayfa);
    }

    private function depolar(Spreadsheet $excel): void
    {
        $sayfa = $this->sayfa($excel, 'Depolar', [
            'ID',
            'Depo Kodu',
            'Depo Adı',
            'İl',
            'İlçe',
            'Adres',
            'Sorumlu',
            'Telefon',
            'Durum'
        ]);

        $satir = 2;

        foreach (Depo::orderBy('id')->get() as $d) {

            $this->satir($sayfa, $satir++, [
                $d->id,
                $d->depo_kodu,
                $d->depo_adi,
                $d->il,
                $d->ilce,
                $d->adres,
                $d->sorumlu,
                $d->telefon,
                $d->aktif ? 'Aktif' : 'Pasif'
            ]);
        }

        $this->bicimlendir($sayfa);
    }

    private function stoklar(Spreadsheet $excel): void
    {
        $sayfa = $this->sayfa($excel, 'Stoklar', [
            'ID',
            'Stok Kodu',
            'Ürün Adı',
            'Depo Kodu',
            'Depo Adı',
            'Miktar',
            'Birim'
        ]);

        $satir = 2;

        foreach (
            Stok::with(['urun', 'depo'])
                ->orderBy('id')->get() as $s
        ) {

            $this->satir($sayfa, $satir++, [
                $s->id,
                $s->urun?->stok_kodu,
                $s->urun?->urun_adi,
                $s->depo?->depo_kodu,
                $s->depo?->depo_adi,
                $this->sayi($s->miktar),
                $s->urun?->birim
            ]);
        }

        $this->bicimlendir($sayfa);
    }

    private function hareketler(Spreadsheet $excel): void
    {
        $sayfa = $this->sayfa($excel, 'Stok Hareketleri', [
            'ID',
            'İşlem Tarihi',
            'Hareket Tipi',
            'Stok Kodu',
            'Ürün Adı',
            'Depo',
            'Hedef Depo',
            'Cari',
            'Miktar',
            'Birim Fiyat',
            'Belge No',
            'Açıklama'
        ]);

        $satir = 2;

        foreach (
            StokHareketi::with([
                'urun',
                'depo',
                'hedefDepo',
                'cari'
            ])->orderBy('id')->get() as $h
        ) {

            $tip = match ($h->hareket_tipi) {
                'giris' => 'Giriş',
                'cikis' => 'Çıkış',
                'transfer' => 'Transfer',
                default => $h->hareket_tipi
            };

            $this->satir($sayfa, $satir++, [
                $h->id,
                $h->islem_tarihi
                    ?->copy()
                    ->timezone('Europe/Istanbul')
                    ->format('d.m.Y H:i:s'),
                $tip,
                $h->urun?->stok_kodu,
                $h->urun?->urun_adi,
                $h->depo?->depo_adi,
                $h->hedefDepo?->depo_adi,
                $h->cari?->unvan,
                $this->sayi($h->miktar),
                $this->sayi($h->birim_fiyat),
                $h->belge_no,
                $h->aciklama
            ]);
        }

        $this->bicimlendir($sayfa);
    }

    public function kaydet(
        string $yol,
        string $tur = 'tumu'
    ): void {

        $excel = $this->olustur($tur);

        try {

            $writer = new Xlsx($excel);

            $writer->save($yol);

        } finally {

            $excel->disconnectWorksheets();
        }
    }
}