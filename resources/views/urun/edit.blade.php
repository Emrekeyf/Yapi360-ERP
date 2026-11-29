
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ürün Düzenle | Yapı360 ERP</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; font-family:Arial,sans-serif; background:#f4f6f9; color:#263345; }
        header { background:#17283e; color:white; padding:22px 35px; }
        header a { color:white; text-decoration:none; margin-right:20px; }
        .container { max-width:1050px; margin:30px auto; padding:20px; }
        .panel { background:white; padding:30px; border-radius:10px; }
        .grid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
        label { display:block; font-weight:bold; margin-bottom:8px; }
        input,select { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:6px; }
        .btn { display:inline-block; background:#2563eb; color:white; padding:12px 20px; border:0; border-radius:6px; text-decoration:none; cursor:pointer; }
        .error { background:#fee2e2; color:#991b1b; padding:15px; border-radius:6px; }
        .info { background:#eff6ff; padding:15px; border-radius:6px; margin:20px 0; }
        @media(max-width:768px) { .grid { grid-template-columns:1fr; } }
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
    <h1>Ürün Düzenle</h1>
    <p>{{ $urun->stok_kodu }} - {{ $urun->urun_adi }}</p>

    <div class="panel">

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('urun.update', $urun) }}">
            @csrf
            @method('PUT')

            <div class="grid">

                @foreach([
                    'stok_kodu' => ['Stok Kodu',50,true],
                    'urun_adi' => ['Ürün Adı',255,true],
                    'kategori' => ['Kategori',100,false],
                    'birim' => ['Birim',30,true],
                    'birim_cevrim' => ['Birim Dönüşümü',100,false],
                    'barkod' => ['Barkod',50,false],
                    'tedarikci' => ['Tedarikçi',255,false]
                ] as $alan => $bilgi)

                    <div>
                        <label>{{ $bilgi[0] }}</label>
                        <input type="text"
                               name="{{ $alan }}"
                               value="{{ old($alan, $urun->$alan) }}"
                               maxlength="{{ $bilgi[1] }}"
                               @if($bilgi[2]) required @endif>
                    </div>

                @endforeach

                @foreach([
                    'alis_fiyati' => ['Alış Fiyatı (TL)','0.01'],
                    'satis_fiyati' => ['Satış Fiyatı (TL)','0.01'],
                    'kdv_orani' => ['KDV Oranı (%)','0.01'],
                    'kritik_stok' => ['Kritik Stok','0.001']
                ] as $alan => $bilgi)

                    <div>
                        <label>{{ $bilgi[0] }}</label>
                        <input type="number"
                               name="{{ $alan }}"
                               value="{{ old($alan, $urun->$alan) }}"
                               min="0"
                               step="{{ $bilgi[1] }}"
                               @if($alan === 'kdv_orani') max="100" required @endif>
                    </div>

                @endforeach

                <div>
                    <label>Ürün Durumu</label>
                    <select name="aktif" required>
                        <option value="1" @selected(old('aktif', (int)$urun->aktif) == 1)>Aktif</option>
                        <option value="0" @selected(old('aktif', (int)$urun->aktif) == 0)>Pasif</option>
                    </select>
                </div>

            </div>

            <div class="info">
                Stoku bulunan ürünler pasifleştirilemez.
                Stoku veya hareket geçmişi bulunan ürünlerin
                birim bilgileri değiştirilemez.
            </div>

            <a class="btn" href="{{ route('urun.index') }}">İptal</a>
            <button class="btn" type="submit">Değişiklikleri Kaydet</button>

        </form>
    </div>
</div>

</body>
</html>
