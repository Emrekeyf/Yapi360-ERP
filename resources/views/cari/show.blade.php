
@extends('erp')

@section('title','Cari Detayı')

@section('content')

<h1>{{ $cari->unvan }}</h1>

<a class="btn" href="{{ route('cari.index') }}">Cari Listesi</a>
<a class="btn gray" href="{{ route('cari.edit',$cari) }}">Düzenle</a>

<br><br>

<div class="panel">

    <h2>Cari Bilgileri</h2>

    <div class="grid">

        @foreach([
            'Cari Kodu'=>$cari->cari_kodu,
            'Cari Tipi'=>['musteri'=>'Müşteri','tedarikci'=>'Tedarikçi','her_ikisi'=>'Her İkisi'][$cari->cari_tipi],
            'Vergi No'=>$cari->vergi_no,
            'Vergi Dairesi'=>$cari->vergi_dairesi,
            'Telefon'=>$cari->telefon,
            'E-posta'=>$cari->email,
            'İl'=>$cari->il,
            'İlçe'=>$cari->ilce,
            'Adres'=>$cari->adres,
            'Satış Temsilcisi'=>$cari->satisci,
            'Durum'=>$cari->aktif?'Aktif':'Pasif'
        ] as $baslik=>$deger)

            <div>
                <strong>{{ $baslik }}</strong>
                <p>{{ $deger ?? '-' }}</p>
            </div>

        @endforeach

    </div>
</div>

<div class="panel">

    <h2>Finansal Başlangıç Bilgileri</h2>

    <div class="grid">
        <div>
            <strong>Açılış Bakiyesi</strong>
            <p>{{ $cari->acilis_bakiyesi !== null ? number_format($cari->acilis_bakiyesi,2,',','.') : '-' }} {{ $cari->doviz }}</p>
        </div>
        <div>
            <strong>Bakiye Yönü</strong>
            <p>{{ ['B'=>'Borç','A'=>'Alacak'][$cari->bakiye_yonu] ?? '-' }}</p>
        </div>
        <div>
            <strong>Risk Limiti</strong>
            <p>{{ $cari->limitsiz_risk ? 'Limitsiz' : ($cari->risk_limiti !== null ? number_format($cari->risk_limiti,2,',','.') : '-') }}</p>
        </div>
        <div>
            <strong>Açılış Tarihi</strong>
            <p>{{ $cari->acilis_bakiye_tarihi?->format('d.m.Y') ?? '-' }}</p>
        </div>
    </div>

    <strong>Notlar</strong>
    <p>{{ $cari->notlar ?? '-' }}</p>

</div>

<div class="panel">

    <h2>Cariye Bağlı Stok Hareketleri</h2>

    <table>
        <thead>
            <tr>
                <th>Tarih</th>
                <th>İşlem</th>
                <th>Ürün</th>
                <th>Depo</th>
                <th>Miktar</th>
                <th>Birim Fiyat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hareketler as $hareket)
                <tr>
                    <td>{{ $hareket->islem_tarihi?->timezone('Asia/Istanbul')->format('d.m.Y H:i') }}</td>
                    <td>{{ ['giris'=>'Giriş','cikis'=>'Çıkış','transfer'=>'Transfer'][$hareket->hareket_tipi] ?? '-' }}</td>
                    <td>{{ $hareket->urun?->urun_adi ?? '-' }}</td>
                    <td>{{ $hareket->depo?->depo_adi ?? '-' }}</td>
                    <td>{{ number_format($hareket->miktar,3,',','.') }}</td>
                    <td>{{ $hareket->birim_fiyat !== null ? number_format($hareket->birim_fiyat,2,',','.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Stok hareketi bulunamadı.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($hareketler->previousPageUrl())
        <a class="btn" href="{{ $hareketler->previousPageUrl() }}">Önceki</a>
    @endif

    Sayfa {{ $hareketler->currentPage() }} / {{ $hareketler->lastPage() }}

    @if($hareketler->nextPageUrl())
        <a class="btn" href="{{ $hareketler->nextPageUrl() }}">Sonraki</a>
    @endif

</div>
@endsection
