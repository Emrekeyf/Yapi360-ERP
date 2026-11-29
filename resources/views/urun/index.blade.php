
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ürün Yönetimi | Yapı360 ERP</title>
    <style>
        * { box-sizing:border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:#f4f6f9; color:#263345; }
        header { background:#17283e; color:white; padding:22px 35px; }
        header a { color:white; text-decoration:none; margin-right:20px; }
        .container { max-width:1500px; margin:30px auto; padding:20px; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:20px; margin:25px 0; }
        .card,.panel { background:white; padding:22px; border-radius:10px; box-shadow:0 2px 8px #0000000a; }
        .card h3 { font-size:15px; color:#64748b; }
        .number { font-size:32px; font-weight:bold; }
        .green { color:#16a34a; }
        .red { color:#dc2626; }
        .orange { color:#d97706; }
        .panel { overflow-x:auto; margin-bottom:20px; }
        .btn { display:inline-block; background:#2563eb; color:white; padding:10px 15px; border:0; border-radius:6px; text-decoration:none; cursor:pointer; }
        .gray { background:#64748b; }
        input,select { padding:11px; border:1px solid #cbd5e1; border-radius:6px; }
        .filters { display:flex; gap:12px; flex-wrap:wrap; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th,td { padding:13px 10px; text-align:left; border-bottom:1px solid #e2e8f0; white-space:nowrap; font-size:14px; }
        th { background:#17283e; color:white; }
        .badge { display:inline-block; padding:6px 10px; border-radius:15px; font-size:12px; font-weight:bold; }
        .active { background:#dcfce7; color:#166534; }
        .passive { background:#fee2e2; color:#991b1b; }
        .critical { background:#fef3c7; color:#92400e; }
        .success { background:#dcfce7; color:#166534; padding:15px; border-radius:6px; margin:15px 0; }
        .error { background:#fee2e2; color:#991b1b; padding:15px; border-radius:6px; }
        .pagination { text-align:center; margin-top:25px; }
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

    <h1>Ürün Yönetimi</h1>
    <p>Malzeme ve ürün kayıtlarının merkezi yönetimi</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <a class="btn" href="{{ route('urun.create') }}">+ Yeni Ürün Ekle</a>

    <div class="cards">

        <div class="card">
            <h3>Toplam Ürün</h3>
            <div class="number">{{ $toplamUrun }}</div>
        </div>

        <div class="card">
            <h3>Aktif Ürün</h3>
            <div class="number green">{{ $aktifUrun }}</div>
        </div>

        <div class="card">
            <h3>Pasif Ürün</h3>
            <div class="number red">{{ $pasifUrun }}</div>
        </div>

        <div class="card">
            <h3>Kritik Stoktaki Ürün</h3>
            <div class="number orange">{{ $kritikUrun }}</div>
        </div>

    </div>

    <div class="panel">

        <form class="filters" method="GET" action="{{ route('urun.index') }}">

            <input type="text" name="arama"
                   value="{{ request('arama') }}"
                   placeholder="Ürün, stok kodu, kategori, barkod"
                   maxlength="255"
                   style="flex:1; min-width:220px;">

            <select name="durum">
                <option value="">Tüm Durumlar</option>
                <option value="1" @selected(request('durum') === '1')>Aktif</option>
                <option value="0" @selected(request('durum') === '0')>Pasif</option>
            </select>

            <button class="btn" type="submit">Ara / Filtrele</button>
            <a class="btn gray" href="{{ route('urun.index') }}">Temizle</a>

        </form>

        <h2>Ürün Listesi</h2>
        <p>Toplam {{ $urunler->total() }} ürün bulundu.</p>

        <table>
            <thead>
                <tr>
                    <th>Stok Kodu</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Birim</th>
                    <th>Alış Fiyatı</th>
                    <th>Satış Fiyatı</th>
                    <th>KDV</th>
                    <th>Toplam Stok</th>
                    <th>Durum</th>
                    <th>Stok Uyarısı</th>
                    <th>İşlemler</th>
                </tr>
            </thead>

            <tbody>

                @forelse($urunler as $urun)

                    @php
                        $stok = $urun->stoklar_sum_miktar ?? 0;
                    @endphp

                    <tr>
                        <td>{{ $urun->stok_kodu }}</td>
                        <td>{{ $urun->urun_adi }}</td>
                        <td>{{ $urun->kategori ?? '-' }}</td>
                        <td>{{ $urun->birim }}</td>
                        <td>{{ $urun->alis_fiyati !== null ? number_format($urun->alis_fiyati,2,',','.').' TL' : '-' }}</td>
                        <td>{{ $urun->satis_fiyati !== null ? number_format($urun->satis_fiyati,2,',','.').' TL' : '-' }}</td>
                        <td>%{{ $urun->kdv_orani }}</td>
                        <td><strong>{{ number_format($stok,3,',','.') }}</strong></td>

                        <td>
                            @if($urun->aktif)
                                <span class="badge active">Aktif</span>
                            @else
                                <span class="badge passive">Pasif</span>
                            @endif
                        </td>

                        <td>
                            @if($urun->aktif && $urun->kritik_stok !== null && $stok <= $urun->kritik_stok)
                                <span class="badge critical">Kritik Stok</span>
                            @elseif($urun->aktif && $urun->kritik_stok !== null)
                                <span class="badge active">Normal</span>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <a class="btn" href="{{ route('urun.show', $urun) }}">Detay</a>
                            <a class="btn gray" href="{{ route('urun.edit', $urun) }}">Düzenle</a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="11">Aramanıza uygun ürün bulunamadı.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

        <div class="pagination">

            @if($urunler->previousPageUrl())
                <a class="btn" href="{{ $urunler->previousPageUrl() }}">Önceki</a>
            @endif

            Sayfa {{ $urunler->currentPage() }} / {{ $urunler->lastPage() }}

            @if($urunler->nextPageUrl())
                <a class="btn" href="{{ $urunler->nextPageUrl() }}">Sonraki</a>
            @endif

        </div>

    </div>
</div>

</body>
</html>
