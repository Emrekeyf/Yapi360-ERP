
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ürün Detayı | Yapı360 ERP</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:#f4f6f9; color:#263345; }
        header { background:#17283e; color:white; padding:22px 35px; }
        header a { color:white; text-decoration:none; margin-right:20px; }
        .container { max-width:1300px; margin:30px auto; padding:20px; }
        .panel { background:white; padding:25px; border-radius:10px; margin-bottom:20px; overflow-x:auto; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:15px; }
        .item { background:#f8fafc; padding:15px; border-radius:6px; }
        .item strong { display:block; margin-bottom:8px; }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:12px; text-align:left; border-bottom:1px solid #e2e8f0; }
        th { background:#17283e; color:white; }
        .btn { display:inline-block; background:#2563eb; color:white; padding:10px 18px; border-radius:6px; text-decoration:none; }
        .warning { background:#fef3c7; color:#92400e; padding:15px; border-radius:6px; }
    </style>
</head>
<body>

<header>
    <h2>Yapı360 ERP</h2>
    <a href="{{ route('urun.index') }}">Ürünler</a>
    <a href="{{ route('stok.index') }}">Stok Yönetimi</a>
    <a href="{{ route('stok.hareketler') }}">Stok Hareketleri</a>
</header>

<div class="container">

    <h1>{{ $urun->urun_adi }}</h1>
    <p>Stok Kodu: {{ $urun->stok_kodu }}</p>

    <p>
        <a class="btn" href="{{ route('urun.index') }}">Ürün Listesi</a>
        <a class="btn" href="{{ route('urun.edit', $urun) }}">Düzenle</a>
    </p>

    <div class="panel">
        <h2>Ürün Bilgileri</h2>

        <div class="grid">

            @foreach([
                'Kategori' => $urun->kategori,
                'Birim' => $urun->birim,
                'Birim Dönüşümü' => $urun->birim_cevrim,
                'Barkod' => $urun->barkod,
                'Tedarikçi' => $urun->tedarikci,
                'Alış Fiyatı' => $urun->alis_fiyati !== null ? number_format($urun->alis_fiyati,2,',','.').' TL' : '-',
                'Satış Fiyatı' => $urun->satis_fiyati !== null ? number_format($urun->satis_fiyati,2,',','.').' TL' : '-',
                'KDV' => '%'.$urun->kdv_orani,
                'Kritik Stok' => $urun->kritik_stok,
                'Toplam Stok' => number_format($toplamStok,3,',','.').' '.$urun->birim,
                'Durum' => $urun->aktif ? 'Aktif' : 'Pasif'
            ] as $baslik => $deger)

                <div class="item">
                    <strong>{{ $baslik }}</strong>
                    {{ $deger ?? '-' }}
                </div>

            @endforeach

        </div>

        @if($urun->aktif && $urun->kritik_stok !== null && $toplamStok <= $urun->kritik_stok)
            <p class="warning">
                Dikkat! Ürün kritik stok seviyesinde.
            </p>
        @endif

    </div>

    <div class="panel">
        <h2>Depolara Göre Stok Dağılımı</h2>

        <table>
            <thead>
                <tr>
                    <th>Depo</th>
                    <th>Miktar</th>
                </tr>
            </thead>
            <tbody>

                @forelse($urun->stoklar as $stok)
                    <tr>
                        <td>{{ $stok->depo?->depo_adi ?? $stok->depo?->ad ?? '-' }}</td>
                        <td>{{ number_format($stok->miktar,3,',','.') }} {{ $urun->birim }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Henüz stok kaydı yok.</td></tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2>Ürünün Stok Hareketleri</h2>

        <table>
            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>İşlem</th>
                    <th>Depo</th>
                    <th>Hedef Depo</th>
                    <th>Miktar</th>
                    <th>Açıklama</th>
                </tr>
            </thead>
            <tbody>

                @forelse($hareketler as $hareket)
                    <tr>
                        <td>{{ $hareket->islem_tarihi?->timezone('Asia/Istanbul')->format('d.m.Y H:i') }}</td>
                        <td>{{ ['giris'=>'Giriş','cikis'=>'Çıkış','transfer'=>'Transfer'][$hareket->hareket_tipi] ?? $hareket->hareket_tipi }}</td>
                        <td>{{ $hareket->depo?->depo_adi ?? $hareket->depo?->ad ?? '-' }}</td>
                        <td>{{ $hareket->hedefDepo?->depo_adi ?? $hareket->hedefDepo?->ad ?? '-' }}</td>
                        <td>{{ number_format($hareket->miktar,3,',','.') }}</td>
                        <td>{{ $hareket->aciklama ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Henüz stok hareketi yok.</td></tr>
                @endforelse

            </tbody>
        </table>

        <p>
            @if($hareketler->previousPageUrl())
                <a class="btn" href="{{ $hareketler->previousPageUrl() }}">Önceki</a>
            @endif

            Sayfa {{ $hareketler->currentPage() }} / {{ $hareketler->lastPage() }}

            @if($hareketler->nextPageUrl())
                <a class="btn" href="{{ $hareketler->nextPageUrl() }}">Sonraki</a>
            @endif
        </p>

    </div>
</div>

</body>
</html>
