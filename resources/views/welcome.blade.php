@extends('erp')

@section('title', 'Yapı360 ERP - Yönetim Paneli')

@section('content')

@php
    $urunSayisi = \App\Models\Urun::count();
    $cariSayisi = \App\Models\Cari::count();
    $depoSayisi = \App\Models\Depo::count();
    $hareketSayisi = \App\Models\StokHareketi::count();

    $giris = \App\Models\StokHareketi::where('hareket_tipi', 'giris')->count();
    $cikis = \App\Models\StokHareketi::where('hareket_tipi', 'cikis')->count();
    $transfer = \App\Models\StokHareketi::where('hareket_tipi', 'transfer')->count();
@endphp

<style>
    .hero {
        background: linear-gradient(120deg, #16263b, #254d85);
        color: white;
        padding: 36px;
        border-radius: 14px;
        margin-bottom: 24px;
    }

    .hero h1 {
        font-size: 34px;
        margin: 0 0 12px;
    }

    .hero p {
        line-height: 1.7;
        color: #e2e8f0;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .dashboard-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 3px 12px #00000008;
        border-top: 4px solid #2563eb;
    }

    .dashboard-number {
        font-size: 34px;
        font-weight: bold;
        margin-top: 12px;
        color: #16263b;
    }

    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
    }

    .module-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #e2e8f0;
    }

    .module-card h3 {
        color: #16263b;
        margin-top: 0;
    }

    .module-card p {
        color: #64748b;
        line-height: 1.6;
        min-height: 50px;
    }

    .module-link {
        display: inline-block;
        padding: 10px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    .chart-track {
        background: #e2e8f0;
        height: 18px;
        border-radius: 6px;
        overflow: hidden;
        margin: 8px 0 18px;
    }

    .chart-bar {
        height: 100%;
        border-radius: 6px;
    }

    .dashboard-footer {
        text-align: center;
        color: #64748b;
        padding: 28px;
        font-size: 13px;
    }
</style>

<div class="hero">
    <div style="font-size:13px; letter-spacing:2px;">
        KURUMSAL KAYNAK PLANLAMA SİSTEMİ
    </div>

    <h1>Yapı360 ERP</h1>

    <p>
        Yapı malzemeleri sektörüne yönelik merkezi ürün,
        cari, depo, stok ve Excel veri yönetim platformu.
    </p>

    <span style="font-size:13px;">
        Sürüm 1.0 | ERP Prototipi | 2026
    </span>
</div>

<h2>Genel Sistem Özeti</h2>

<div class="dashboard-grid">

    <div class="dashboard-card">
        Toplam Ürün
        <div class="dashboard-number">{{ $urunSayisi }}</div>
    </div>

    <div class="dashboard-card">
        Toplam Cari
        <div class="dashboard-number">{{ $cariSayisi }}</div>
    </div>

    <div class="dashboard-card">
        Toplam Depo
        <div class="dashboard-number">{{ $depoSayisi }}</div>
    </div>

    <div class="dashboard-card">
        Stok Hareketleri
        <div class="dashboard-number">{{ $hareketSayisi }}</div>
    </div>

</div>

<h2>Yönetim Modülleri</h2>

<div class="module-grid">

    @foreach([
        ['Ürün Yönetimi', 'Ürün kartları, fiyatlar, kategoriler ve kritik stok takibi.', 'urun.index'],
        ['Cari Yönetimi', 'Müşteri ve tedarikçi kayıtlarının merkezi yönetimi.', 'cari.index'],
        ['Depo Yönetimi', 'Depoların ve depo bilgilerinin yönetilmesi.', 'depo.index'],
        ['Stok Yönetimi', 'Stok giriş, çıkış ve depolar arası transfer işlemleri.', 'stok.index'],
        ['Stok Hareketleri', 'İşlem geçmişi, hareket kayıtları ve filtreleme.', 'stok.hareketler'],
        ['Excel Yönetimi', 'Veri analizi, doğrulama, içe ve dışa aktarma.', 'excel.index']
    ] as $modul)

        <div class="module-card">
            <h3>{{ $modul[0] }}</h3>
            <p>{{ $modul[1] }}</p>
            <a class="module-link" href="{{ route($modul[2]) }}">
                Modülü Aç
            </a>
        </div>

    @endforeach

</div>

<div class="panel" style="margin-top:24px;">
    <h2>Stok Hareketlerinin Dağılımı</h2>

    Stok Girişleri: <strong>{{ $giris }}</strong>

    <div class="chart-track">
        <div class="chart-bar"
             style="background:#16a34a; width:{{ $hareketSayisi ? $giris / $hareketSayisi * 100 : 0 }}%;">
        </div>
    </div>

    Stok Çıkışları: <strong>{{ $cikis }}</strong>

    <div class="chart-track">
        <div class="chart-bar"
             style="background:#dc2626; width:{{ $hareketSayisi ? $cikis / $hareketSayisi * 100 : 0 }}%;">
        </div>
    </div>

    Depo Transferleri: <strong>{{ $transfer }}</strong>

    <div class="chart-track">
        <div class="chart-bar"
             style="background:#2563eb; width:{{ $hareketSayisi ? $transfer / $hareketSayisi * 100 : 0 }}%;">
        </div>
    </div>
</div>

<div class="dashboard-footer">
    Yapı360 ERP © 2026 | Geliştirici: Emre Keyf
    <br>
    PHP · Laravel · MySQL
</div>

@endsection
