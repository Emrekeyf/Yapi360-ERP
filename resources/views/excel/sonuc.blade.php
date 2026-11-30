
@extends('erp')

@section('title', 'Excel Aktarım Sonuç Raporu')

@section('content')

@php
    $duzeltilenler = $sonuc['duzeltilenler'] ?? [];
    $aktarilmayanlar = $sonuc['aktarilmayanlar'] ?? [];
    $atlananlar = $sonuc['atlananlar'] ?? [];
@endphp

<div class="panel">

    <h1>Excel Aktarım Sonuç Raporu</h1>

    <div class="success">
        Aktarım işlemi tamamlandı. Yeni kayıtlar veritabanına eklendi.
        Mevcut kayıtların üzerine yazılmadı.
    </div>

    <div class="cards">

        <div class="card">
            <h3>Aktarılan Ürün</h3>
            <div class="number">{{ $sonuc['urun'] }}</div>
        </div>

        <div class="card">
            <h3>Aktarılan Cari</h3>
            <div class="number">{{ $sonuc['cari'] }}</div>
        </div>

        <div class="card">
            <h3>Toplam Başarılı</h3>
            <div class="number" style="color:#15803d">
                {{ $sonuc['toplam'] }}
            </div>
        </div>

        <div class="card">
            <h3>Atlanan Kayıt</h3>
            <div class="number" style="color:#dc2626">
                {{ count($atlananlar) }}
            </div>
        </div>

        <div class="card">
            <h3>Dönüştürülen Kayıt</h3>
            <div class="number" style="color:#2563eb">
                {{ count($duzeltilenler) }}
            </div>
        </div>

        <div class="card">
            <h3>Aktarılmayan Alan</h3>
            <div class="number" style="color:#d97706">
                {{ count($aktarilmayanlar) }}
            </div>
        </div>

    </div>

</div>

{{-- OTOMATİK DÖNÜŞTÜRÜLEN KAYITLAR --}}
<div class="panel">

    <h2>Otomatik Temizlenen ve Dönüştürülen Kayıtlar</h2>

    <p>
        Excel dosyasındaki bazı değerler, aktarım öncesinde sistemin
        standart veri biçimine dönüştürülmüştür.
    </p>

    @if(count($duzeltilenler) > 0)

        <p>
            <strong>{{ count($duzeltilenler) }}</strong>
            kayıtta en az bir alan dönüşümü tespit edildi.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Sayfa</th>
                    <th>Excel Satırı</th>
                    <th>Kod</th>
                    <th>Kayıt Adı</th>
                    <th>Alan</th>
                    <th>Eski Değer</th>
                    <th>Yeni Değer</th>
                </tr>
            </thead>

            <tbody>
                @foreach($duzeltilenler as $kayit)

                    @foreach($kayit['degisiklikler'] as $degisiklik)

                        <tr>
                            <td>{{ $kayit['sayfa'] }}</td>
                            <td>{{ $kayit['satir'] }}</td>
                            <td>{{ $kayit['kod'] }}</td>
                            <td>{{ $kayit['isim'] }}</td>
                            <td>{{ $degisiklik['alan'] }}</td>
                            <td>{{ $degisiklik['eski'] }}</td>
                            <td style="color:#15803d">
                                {{ $degisiklik['yeni'] }}
                            </td>
                        </tr>

                    @endforeach

                @endforeach
            </tbody>
        </table>

    @else

        <p>Otomatik değer dönüşümü tespit edilmedi.</p>

    @endif

</div>

{{-- ATLANAN KAYITLAR --}}
<div class="panel">

    <h2>Atlanan Kayıtlar</h2>

    <p>
        Bu kayıtlar doğrulama veya aktarım kontrollerinden geçemediği
        için veritabanına eklenmedi.
    </p>

    @if(count($atlananlar) > 0)

        <table>
            <thead>
                <tr>
                    <th>Sayfa</th>
                    <th>Excel Satırı</th>
                    <th>Kod</th>
                    <th>Kayıt Adı</th>
                    <th>Atlanma Nedeni</th>
                </tr>
            </thead>

            <tbody>
                @foreach($atlananlar as $kayit)

                    <tr>
                        <td>{{ $kayit['sayfa'] ?? '-' }}</td>
                        <td>{{ $kayit['satir'] ?? '-' }}</td>
                        <td>{{ $kayit['kod'] ?? '-' }}</td>
                        <td>{{ $kayit['isim'] ?? '-' }}</td>
                        <td style="color:#b91c1c">
                            {{ implode(' | ', $kayit['hatalar'] ?? []) }}
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

    @else

        <p>Atlanan kayıt bulunmuyor.</p>

    @endif

</div>

{{-- AKTARILMAYAN ALANLAR --}}
<div class="panel">

    <h2>Aktarılmayan Eski Bilgiler</h2>

    <p>
        Aşağıdaki bilgiler kaynak Excel dosyasında bulunduğu hâlde
        mevcut aktarım kapsamına dahil edilmedi.
    </p>

    @if(count($aktarilmayanlar) > 0)

        <table>
            <thead>
                <tr>
                    <th>Sayfa</th>
                    <th>Excel Satırı</th>
                    <th>Kod</th>
                    <th>Kayıt Adı</th>
                    <th>Alan</th>
                    <th>Excel'deki Değer</th>
                    <th>Neden</th>
                </tr>
            </thead>

            <tbody>
                @foreach($aktarilmayanlar as $kayit)

                    <tr>
                        <td>{{ $kayit['sayfa'] }}</td>
                        <td>{{ $kayit['satir'] }}</td>
                        <td>{{ $kayit['kod'] }}</td>
                        <td>{{ $kayit['isim'] }}</td>
                        <td>{{ $kayit['alan'] }}</td>
                        <td>{{ $kayit['deger'] }}</td>
                        <td style="color:#d97706">
                            {{ $kayit['neden'] }}
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

    @else

        <p>Aktarılmayan dolu alan bulunmuyor.</p>

    @endif

</div>

{{-- AKTARIM KAPSAMI --}}
<div class="panel">

    <h2>Aktarım Kapsamı ve Önemli Notlar</h2>

    <ul>
        <li>Ürün ve cari kartları yeni kayıt olarak oluşturuldu.</li>
        <li>Mevcut ürün ve cari kayıtlarının üzerine yazılmadı.</li>
        <li>Hatalı veya mükerrer kayıtlar atlandı.</li>
        <li>Merkez Depo ve OSB Depo eski stok miktarları stok hareketlerine aktarılmadı.</li>
        <li>Cari risk limitleri ve açılış bakiyeleri aktarılmadı.</li>
        <li>Bakiye yönü ve döviz bilgileri aktarılmadı.</li>
        <li>Yeni ürün ve cari kartları aktif olarak oluşturuldu.</li>
    </ul>

    <div class="success">
        Aktarım raporu tamamlandı. Sayısal değerler, işlem sonucunda
        oluşturulan kayıtlar üzerinden gösterilmektedir.
    </div>

    <br>

    <a href="{{ route('excel.index') }}" class="btn">
        Yeni Excel Dosyası Aktar
    </a>

</div>

@endsection
