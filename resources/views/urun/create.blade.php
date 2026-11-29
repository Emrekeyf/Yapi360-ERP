
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Ürün | Yapı360 ERP</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263345;
        }

        header {
            background: #17283e;
            color: white;
            padding: 22px 35px;
        }

        header h2 {
            margin: 0 0 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 22px;
        }

        .container {
            max-width: 1050px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        .required {
            color: #dc2626;
        }

        .section-title {
            margin-top: 30px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        button, .cancel {
            padding: 13px 22px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #2563eb;
            color: white;
        }

        button:hover {
            background: #1d4ed8;
        }

        .cancel {
            background: #e2e8f0;
            color: #263345;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .info-box {
            background: #eff6ff;
            color: #1e40af;
            padding: 15px;
            border-radius: 6px;
            margin-top: 25px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Yapı360 ERP</h2>

    <nav>
        <a href="{{ route('urun.index') }}">Ürünler</a>
        <a href="{{ route('stok.index') }}">Stok Yönetimi</a>
        <a href="{{ route('stok.hareketler') }}">Stok Hareketleri</a>
    </nav>
</header>

<div class="container">

    <h1>Yeni Ürün Ekle</h1>
    <p>Sisteme yeni malzeme veya ürün kaydı oluşturun.</p>

    <div class="form-box">

        @if($errors->any())
            <div class="error-box">
                <strong>Lütfen aşağıdaki hataları düzeltin:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('urun.store') }}">

            @csrf

            <h2>Temel Ürün Bilgileri</h2>

            <div class="form-grid">

                <div>
                    <label>Stok Kodu <span class="required">*</span></label>
                    <input type="text" name="stok_kodu"
                           value="{{ old('stok_kodu') }}"
                           maxlength="50" required
                           placeholder="Örn: DEMO-U002">
                </div>

                <div>
                    <label>Ürün Adı <span class="required">*</span></label>
                    <input type="text" name="urun_adi"
                           value="{{ old('urun_adi') }}"
                           maxlength="255" required
                           placeholder="Örn: İnşaat Demiri 12 mm">
                </div>

                <div>
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                           value="{{ old('kategori') }}"
                           maxlength="100"
                           placeholder="Örn: İnşaat Malzemeleri">
                </div>

                <div>
                    <label>Birim <span class="required">*</span></label>
                    <input type="text" name="birim"
                           value="{{ old('birim') }}"
                           maxlength="30" required
                           placeholder="Örn: Kg, Adet, Ton">
                </div>

                <div>
                    <label>Birim Dönüşümü</label>
                    <input type="text" name="birim_cevrim"
                           value="{{ old('birim_cevrim') }}"
                           maxlength="100"
                           placeholder="Örn: 1 Ton = 1000 Kg">
                </div>

                <div>
                    <label>Barkod</label>
                    <input type="text" name="barkod"
                           value="{{ old('barkod') }}"
                           maxlength="50">
                </div>

            </div>

            <h2 class="section-title">Fiyat ve Stok Bilgileri</h2>

            <div class="form-grid">

                <div>
                    <label>Alış Fiyatı (TL)</label>
                    <input type="number" name="alis_fiyati"
                           value="{{ old('alis_fiyati') }}"
                           min="0" step="0.01">
                </div>

                <div>
                    <label>Satış Fiyatı (TL)</label>
                    <input type="number" name="satis_fiyati"
                           value="{{ old('satis_fiyati') }}"
                           min="0" step="0.01">
                </div>

                <div>
                    <label>KDV Oranı (%) <span class="required">*</span></label>
                    <input type="number" name="kdv_orani"
                           value="{{ old('kdv_orani', 20) }}"
                           min="0" max="100" step="0.01" required>
                </div>

                <div>
                    <label>Kritik Stok Miktarı</label>
                    <input type="number" name="kritik_stok"
                           value="{{ old('kritik_stok') }}"
                           min="0" step="0.001">
                </div>

                <div>
                    <label>Tedarikçi</label>
                    <input type="text" name="tedarikci"
                           value="{{ old('tedarikci') }}"
                           maxlength="255">
                </div>

                <div>
                    <label>Ürün Durumu <span class="required">*</span></label>
                    <select name="aktif" required>
                        <option value="1" @selected(old('aktif', '1') == '1')>
                            Aktif
                        </option>

                        <option value="0" @selected(old('aktif') == '0' && old('aktif') !== null)>
                            Pasif
                        </option>
                    </select>
                </div>

            </div>

            <div class="info-box">
                Yeni ürünün başlangıç stok miktarı sıfırdır.
                Stok miktarını Stok Yönetimi ekranından
                stok girişi yaparak artırabilirsiniz.
            </div>

            <div class="actions">

                <a class="cancel" href="{{ route('urun.index') }}">
                    İptal
                </a>

                <button type="submit">
                    Ürünü Kaydet
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
