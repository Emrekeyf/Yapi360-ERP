<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yapı360 ERP | Stok Hareketleri</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #17283e;
            color: white;
            padding: 22px 30px;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 1500px;
            margin: auto;
            padding: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .card, .panel {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #0000000a;
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 32px;
            margin: 12px 0 0;
        }

        .giris { color: #15803d; }
        .cikis { color: #b91c1c; }
        .transfer { color: #2563eb; }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: end;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        select, input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        button, .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .secondary {
            background: #64748b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 14px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            white-space: nowrap;
        }

        .status {
            font-weight: bold;
            white-space: nowrap;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>Yapı360 ERP</header>

<div class="container">

    <a href="{{ route('stok.index') }}" class="btn secondary">
        Stok Yönetimine Dön
    </a>

    <h1>Stok Hareket Geçmişi</h1>

    <p>Malzeme giriş, çıkış ve transfer kayıtları</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="cards">

        <div class="card">
            Toplam Hareket
            <h2>{{ $girisSayisi + $cikisSayisi + $transferSayisi }}</h2>
        </div>

        <div class="card">
            Stok Girişleri
            <h2 class="giris">{{ $girisSayisi }}</h2>
        </div>

        <div class="card">
            Stok Çıkışları
            <h2 class="cikis">{{ $cikisSayisi }}</h2>
        </div>

        <div class="card">
            Depo Transferleri
            <h2 class="transfer">{{ $transferSayisi }}</h2>
        </div>

    </div>

    <div class="panel">

        <h2>Hareketleri Filtrele</h2>

        <form method="GET" action="{{ route('stok.hareketler') }}">

            <div class="filters">

                <div>
                    <label>İşlem Türü</label>

                    <select name="hareket_tipi">
                        <option value="">Tüm İşlemler</option>

                        <option value="giris"
                            @selected(request('hareket_tipi') === 'giris')>
                            Stok Girişi
                        </option>

                        <option value="cikis"
                            @selected(request('hareket_tipi') === 'cikis')>
                            Stok Çıkışı
                        </option>

                        <option value="transfer"
                            @selected(request('hareket_tipi') === 'transfer')>
                            Transfer
                        </option>
                    </select>
                </div>

                <div>
                    <label>Depo</label>

                    <select name="depo_id">
                        <option value="">Tüm Depolar</option>

                        @foreach($depolar as $depo)
                            <option value="{{ $depo->id }}"
                                @selected(request('depo_id') == $depo->id)>

                                {{ $depo->ad ?? $depo->depo_adi ?? $depo->id }}

                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Başlangıç Tarihi</label>

                    <input type="date" name="baslangic"
                           value="{{ request('baslangic') }}">
                </div>

                <div>
                    <label>Bitiş Tarihi</label>

                    <input type="date" name="bitis"
                           value="{{ request('bitis') }}">
                </div>

                <div>
                    <button type="submit">Filtrele</button>

                    <a href="{{ route('stok.hareketler') }}"
                       class="btn secondary">
                        Temizle
                    </a>
                </div>

            </div>

        </form>

    </div>

    <div class="panel">

        <h2>Stok Hareketleri</h2>

        <p>Bulunan kayıt: {{ $hareketler->total() }}</p>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tarih</th>
                        <th>İşlem</th>
                        <th>Ürün</th>
                        <th>Depo</th>
                        <th>Hedef Depo</th>
                        <th>Cari</th>
                        <th>Miktar</th>
                        <th>Birim Fiyat</th>
                        <th>Açıklama</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($hareketler as $hareket)

                        <tr>

                            <td>{{ $hareket->id }}</td>

                            <td>
                              {{ $hareket->islem_tarihi?->timezone('Asia/Istanbul')->format('d.m.Y H:i') }}
                            </td>

                            <td class="status {{ $hareket->hareket_tipi }}">

                                @if($hareket->hareket_tipi === 'giris')
                                    Stok Girişi
                                @elseif($hareket->hareket_tipi === 'cikis')
                                    Stok Çıkışı
                                @else
                                    Transfer
                                @endif

                            </td>

                            <td>
                                {{ $hareket->urun?->ad ?? $hareket->urun?->urun_adi ?? '-' }}
                            </td>

                            <td>
                                {{ $hareket->depo?->ad ?? $hareket->depo?->depo_adi ?? '-' }}
                            </td>

                            <td>
                                {{ $hareket->hedefDepo?->ad ?? $hareket->hedefDepo?->depo_adi ?? '-' }}
                            </td>

                            <td>
                                {{ $hareket->cari?->unvan ?? $hareket->cari?->ad ?? '-' }}
                            </td>

                            <td>
                                {{ number_format($hareket->miktar, 3, ',', '.') }}
                            </td>

                            <td>
                                @if($hareket->hareket_tipi === 'transfer')
                                    -
                                @else
                                    {{ number_format($hareket->birim_fiyat, 2, ',', '.') }} TL
                                @endif
                            </td>

                            <td>{{ $hareket->aciklama ?? '-' }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">
                                Aramanıza uygun stok hareketi bulunamadı.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">

            @if($hareketler->previousPageUrl())
                <a class="btn"
                   href="{{ $hareketler->previousPageUrl() }}">
                    Önceki
                </a>
            @endif

            <span>
                Sayfa {{ $hareketler->currentPage() }}
                / {{ $hareketler->lastPage() }}
            </span>

            @if($hareketler->nextPageUrl())
                <a class="btn"
                   href="{{ $hareketler->nextPageUrl() }}">
                    Sonraki
                </a>
            @endif

        </div>

    </div>

</div>

</body>
</html>