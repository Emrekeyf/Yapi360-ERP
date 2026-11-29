@extends('erp')

@section('title', 'Excel Aktarim Sonucu')

@section('content')

<div class="panel">

    <h1>Excel Aktarim Sonucu</h1>

    <div class="success">
        Excel veri aktarimi basariyla tamamlandi.
    </div>

    <div class="cards">

        <div class="card">
            <h3>Aktarilan Urun</h3>
            <div class="number">
                {{ $sonuc['urun'] }}
            </div>
        </div>

        <div class="card">
            <h3>Aktarilan Cari</h3>
            <div class="number">
                {{ $sonuc['cari'] }}
            </div>
        </div>

        <div class="card">
            <h3>Toplam Aktarilan</h3>
            <div class="number" style="color:#15803d">
                {{ $sonuc['toplam'] }}
            </div>
        </div>

        <div class="card">
            <h3>Atlanan Kayit</h3>
            <div class="number" style="color:#dc2626">
                {{ $sonuc['atlanan'] }}
            </div>
        </div>

    </div>

    <p>
        Mevcut kayitlarin uzerine yazilmadi.
        Stok miktarlari, risk limitleri ve acilis
        bakiyeleri aktarilmadi.
    </p>

    <a class="btn" href="{{ route('urun.index') }}">
        Urunleri Gor
    </a>

    <a class="btn" href="{{ route('cari.index') }}">
        Carileri Gor
    </a>

    <a class="btn gray" href="{{ route('excel.index') }}">
        Yeni Excel Analizi
    </a>

</div>

@if(count($sonuc['atlananlar']) > 0)

<div class="panel">

    <h2>Aktarilmayan Kayitlar</h2>

    <p>
        Asagidaki kayitlar duzeltilmek uzere
        aktarim disinda birakilmistir.
    </p>

    <div style="overflow-x:auto">

        <table>

            <thead>
                <tr>
                    <th>Sayfa</th>
                    <th>Satir</th>
                    <th>Kod</th>
                    <th>Isim</th>
                    <th>Aktarilmama Nedeni</th>
                </tr>
            </thead>

            <tbody>

                @foreach($sonuc['atlananlar'] as $kayit)

                <tr>
                    <td>{{ $kayit['sayfa'] }}</td>
                    <td>{{ $kayit['satir'] }}</td>
                    <td>{{ $kayit['kod'] }}</td>
                    <td>{{ $kayit['isim'] }}</td>
                    <td style="color:#b91c1c">
                        {{ implode(' | ', $kayit['hatalar']) }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endif

@endsection