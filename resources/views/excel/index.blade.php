@extends('erp')

@section('title','Excel Yönetimi')

@section('content')

<h1>Excel Veri Yönetimi</h1>

<p>Ürün, cari, depo ve stok verilerinin içe ve dışa aktarılması.</p>

<div class="panel">

    <h2>Excel İçe Aktarma</h2>

    <p>Eski ürün ve cari kayıtlarını sisteme aktarın.</p>

    <form method="POST"
          action="{{ route('excel.onizleme') }}"
          enctype="multipart/form-data">

        @csrf

        <label>Excel Dosyası (.xlsx)</label>

        <input type="file"
               name="dosya"
               accept=".xlsx"
               required>

        <p>Maksimum dosya boyutu: 5 MB</p>

        <button class="btn" type="submit">
            Dosyayı Analiz Et
        </button>

    </form>

</div>

<div class="panel">

    <h2>Excel Dışa Aktarma</h2>

    <p>Sistemdeki güncel verileri Excel formatında indirin.</p>

    <div class="card" style="margin-bottom:20px;">

        <h3>Tüm ERP Verileri</h3>

        <p>
            Ürünler, cariler, depolar, stoklar ve stok
            hareketleri tek Excel dosyasında ayrı
            sayfalar halinde hazırlanır.
        </p>

        <a class="btn"
           style="background:#15803d;color:white;"
           href="{{ route('excel.indir', ['tur'=>'tumu']) }}">

            Tüm Verileri Excel Olarak İndir

        </a>

    </div>

    <div class="grid">

        @foreach([
            'urunler' => [
                'Ürün Listesi',
                'Ürün kartları, fiyatlar, KDV ve toplam stoklar.'
            ],
            'cariler' => [
                'Cari Listesi',
                'Müşteri ve tedarikçi bilgileri.'
            ],
            'depolar' => [
                'Depo Listesi',
                'Depo bilgileri ve sorumluları.'
            ],
            'stoklar' => [
                'Güncel Stok Listesi',
                'Depolara göre mevcut stok miktarları.'
            ],
            'hareketler' => [
                'Stok Hareketleri',
                'Giriş, çıkış ve transfer kayıtları.'
            ]
        ] as $tur => $bilgi)

            <div class="card">

                <h3>{{ $bilgi[0] }}</h3>

                <p>{{ $bilgi[1] }}</p>

                <a class="btn"
                   href="{{ route('excel.indir', ['tur'=>$tur]) }}">

                    Excel İndir

                </a>

            </div>

        @endforeach

    </div>

    <p>
        <strong>Not:</strong>
        Dışa aktarılan dosyalar raporlama amaçlıdır.
        Eski veri aktarım şablonuyla aynı formatta değildir.
    </p>

</div>

<div class="panel">

    <h2>İçe Aktarım Süreci</h2>

    <p>1. Excel dosyasının yüklenmesi</p>
    <p>2. Kayıtların önizlenmesi</p>
    <p>3. Veri doğrulama ve hata kontrolü</p>
    <p>4. Kullanıcı onayı</p>
    <p>5. Veritabanına aktarım</p>

    <p>
        <strong>
            Önizleme sırasında veritabanına kayıt eklenmez.
        </strong>
    </p>

</div>

@endsection