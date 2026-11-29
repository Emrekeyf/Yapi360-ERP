<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yapı360 ERP | Stok Yönetimi</title>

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
            max-width: 1400px;
            margin: auto;
            padding: 25px;
        }

        .cards, .forms {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card, .panel {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #0000000a;
        }

        .card span {
            color: #64748b;
        }

        .card h2 {
            font-size: 32px;
            margin: 12px 0 0;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 7px 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font: inherit;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .giris { background: #15803d; }
        .cikis { background: #b91c1c; }
        .transfer { background: #2563eb; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        th { background: #f8fafc; }

        .success, .error {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrap {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<header>Yapı360 ERP</header>

<div class="container">

    <h1>Stok Yönetimi</h1>
    <p>Malzeme, depo ve stok hareketleri yönetim sistemi</p>
<div style="margin: 20px 0;">
    <a href="{{ route('stok.hareketler') }}"
       style="display: inline-block;
              background: #17283e;
              color: white;
              padding: 12px 20px;
              border-radius: 6px;
              text-decoration: none;
              font-weight: bold;">
        Stok Hareket Geçmişi
    </a>
</div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="cards">

        <div class="card">
            <span>Ürün Çeşidi</span>
            <h2>{{ $urunler->count() }}</h2>
        </div>

        <div class="card">
            <span>Depo Sayısı</span>
            <h2>{{ $depolar->count() }}</h2>
        </div>

        <div class="card">
            <span>Cari Sayısı</span>
            <h2>{{ $cariler->count() }}</h2>
        </div>

        <div class="card">
            <span>Stok Kayıtları</span>
            <h2>{{ $stoklar->count() }}</h2>
        </div>

    </div>

    <div class="forms">

        @foreach(['giris' => 'Stok Girişi', 'cikis' => 'Stok Çıkışı', 'transfer' => 'Depo Transferi'] as $islem => $baslik)

        <div class="panel">

            <h2>{{ $baslik }}</h2>

            <form method="POST" action="{{ route('stok.' . $islem) }}">

                @csrf

                <label>Ürün</label>
                <select name="urun_id" required>
                    <option value="">Ürün seçiniz</option>
                    @foreach($urunler as $urun)
                        <option value="{{ $urun->id }}">
                            {{ $urun->ad ?? $urun->urun_adi ?? ('Ürün #' . $urun->id) }}
                        </option>
                    @endforeach
                </select>

                <label>{{ $islem === 'transfer' ? 'Kaynak Depo' : 'Depo' }}</label>

                <select name="depo_id" required>
                    <option value="">Depo seçiniz</option>
                    @foreach($depolar as $depo)
                        <option value="{{ $depo->id }}">
                            {{ $depo->ad ?? $depo->depo_adi ?? ('Depo #' . $depo->id) }}
                        </option>
                    @endforeach
                </select>

                @if($islem === 'transfer')

                    <label>Hedef Depo</label>
                    <select name="hedef_depo_id" required>
                        <option value="">Hedef depo seçiniz</option>
                        @foreach($depolar as $depo)
                            <option value="{{ $depo->id }}">
                                {{ $depo->ad ?? $depo->depo_adi ?? ('Depo #' . $depo->id) }}
                            </option>
                        @endforeach
                    </select>

                @else

                    <label>Cari</label>
                    <select name="cari_id">
                        <option value="">Cari seçiniz (isteğe bağlı)</option>
                        @foreach($cariler as $cari)
                            <option value="{{ $cari->id }}">
                                {{ $cari->unvan ?? $cari->ad ?? ('Cari #' . $cari->id) }}
                            </option>
                        @endforeach
                    </select>

                    <label>Birim Fiyat (TL)</label>
                    <input type="number" name="birim_fiyat"
                           min="0" step="0.01" value="0" required>

                @endif

                <label>Miktar</label>
                <input type="number" name="miktar"
                       min="0.001" step="0.001" required>

                <label>Açıklama</label>
                <textarea name="aciklama" rows="2"
                          maxlength="255"></textarea>

                <button type="submit" class="{{ $islem }}">
                    {{ $baslik }} Yap
                </button>

            </form>

        </div>

        @endforeach

    </div>

    <div class="panel">

        <h2>Mevcut Stoklar</h2>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ürün</th>
                        <th>Depo</th>
                        <th>Stok Miktarı</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($stoklar as $stok)

                        @php
                            $urun = $urunler->firstWhere('id', $stok->urun_id);
                            $depo = $depolar->firstWhere('id', $stok->depo_id);
                        @endphp

                        <tr>
                            <td>{{ $stok->id }}</td>
                            <td>{{ $urun->ad ?? $urun->urun_adi ?? $stok->urun_id }}</td>
                            <td>{{ $depo->ad ?? $depo->depo_adi ?? $stok->depo_id }}</td>
                            <td>{{ number_format($stok->miktar, 3, ',', '.') }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">Henüz stok kaydı bulunmuyor.</td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>