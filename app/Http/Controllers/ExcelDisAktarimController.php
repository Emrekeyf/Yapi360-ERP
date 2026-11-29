<?php

namespace App\Http\Controllers;

use App\Services\ExcelDisAktarimService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ExcelDisAktarimController extends Controller
{
    public function indir(
        string $tur,
        ExcelDisAktarimService $service
    ) {
        $turler = [
            'tumu',
            'urunler',
            'cariler',
            'depolar',
            'stoklar',
            'hareketler'
        ];

        abort_unless(in_array($tur, $turler, true), 404);

        $klasor = storage_path('app/excel/raporlar');

        File::ensureDirectoryExists($klasor);

        $dosyaAdi = 'Yapi360_'.$tur.'_'
            .now()->format('Y-m-d_H-i-s').'.xlsx';

        $yol = $klasor.'/'.Str::uuid().'.xlsx';

        try {

            $service->kaydet($yol, $tur);

            return response()
                ->download($yol, $dosyaAdi, [
                    'Content-Type' =>
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Cache-Control' => 'no-store'
                ])
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            File::delete($yol);

            report($e);

            return redirect()
                ->route('excel.index')
                ->withErrors([
                    'dosya' => 'Excel raporu olusturulamadi.'
                ]);
        }
    }
}