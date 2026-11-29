@extends('erp')

@section('title', 'Excel Analiz Raporu')

@section('content')

<div class="panel">

    <h1>Excel Analiz Raporu</h1>

    <p>Dosya: <strong>{{ $dosyaAdi }}</strong></p>

    <a class="btn gray" href="{{ route('excel.index') }}">
        Yeni Dosya Yukle
    </a>

    <div class="cards">

        <div class="card">
            <h3>Toplam Kayit</h3>
            <div class="number">
                {{ array_sum(array_column($raporlar, 'toplam')) }}
            </div>
        </div>

        <div class="card">
            <h3>Aktarilabilir Urun</h3>
            <div class="number">
                {{ $aktarimOzeti['urun'] }}
            </div>
        </div>

        <div class="card">
            <h3>Aktarilabilir Cari</h3>
            <div class="number">
                {{ $aktarimOzeti['cari'] }}
            </div>
        </div>

        <div class="card">
            <h3>Toplam Aktarilabilir</h3>
            <div class="number" style="color:#15803d">
                {{ $aktarimOzeti['toplam'] }}
            </div>
        </div>

        <div class="card">
            <h3>Atlanacak Kayit</h3>
            <div class="number" style="color:#dc2626">
                {{ $aktarimOzeti['atlanan'] }}
            </div>
        </div>

        <div class="card">
            <h3>Stok Uyarili Kayit</h3>
            <div class="number" style="color:#d97706">
                {{ array_sum(array_column($raporlar, 'uyarili')) }}
            </div>
        </div>

    </div>

</div>

@foreach($raporlar as $rapor)

<div class="panel">

    <h2>{{ $rapor['sayfa'] }}</h2>

    <p>
        Toplam: {{ $rapor['toplam'] }} |
        Ilk Kontrol Basarili: {{ $rapor['sorunsuz'] }} |
        Hatali: {{ $rapor['hatali'] }} |
        Stok Uyarili: {{ $rapor['uyarili'] }}
    </p>

    <details>

        <summary>
            Hatali Kayitlar ({{ $rapor['hatali'] }})
        </summary>

        <table>

            <thead>
                <tr>
                    <th>Satir</th>
                    <th>Kod</th>
                    <th>Isim</th>
                    <th>Hata</th>
                </tr>
            </thead>

            <tbody>

                @foreach($rapor['kayitlar'] as $kayit)

                    @if(!empty($kayit['hatalar']))

                    <tr>
                        <td>{{ $kayit['satir_no'] }}</td>
                        <td>{{ $kayit['kod'] }}</td>
                        <td>{{ $kayit['isim'] }}</td>
                        <td style="color:#b91c1c">
                            {{ implode(' | ', $kayit['hatalar']) }}
                        </td>
                    </tr>

                    @endif

                @endforeach

            </tbody>

        </table>

    </details>

    <details>

        <summary>
            Stok Uyarilari ({{ $rapor['uyarili'] }})
        </summary>

        <table>

            <thead>
                <tr>
                    <th>Satir</th>
                    <th>Kod</th>
                    <th>Isim</th>
                    <th>Uyari</th>
                </tr>
            </thead>

            <tbody>

                @foreach($rapor['kayitlar'] as $kayit)

                    @if(!empty($kayit['uyarilar']))

                    <tr>
                        <td>{{ $kayit['satir_no'] }}</td>
                        <td>{{ $kayit['kod'] }}</td>
                        <td>{{ $kayit['isim'] }}</td>
                        <td style="color:#d97706">
                            {{ implode(' | ', $kayit['uyarilar']) }}
                        </td>
                    </tr>

                    @endif

                @endforeach

            </tbody>

        </table>

    </details>

</div>

@endforeach

@foreach($sayfalar as $sayfa)

    @if($sayfa['sayfa'] === 'Açıklama')

    <div class="panel">

        <h2>Excel Dosyasi Notlari</h2>

        @foreach($sayfa['kayitlar'] as $kayit)

            <p>{{ $kayit['veriler'][0] ?? '' }}</p>

        @endforeach

    </div>

    @endif

@endforeach

<div class="panel">

    <h2>Veritabani Aktarim Onayi</h2>

    <div class="success">
        Analiz tamamlandi.
        Henuz veritabanina kayit eklenmedi.
    </div>

    <p>
        Aktarilabilir urun:
        <strong>{{ $aktarimOzeti['urun'] }}</strong>
    </p>

    <p>
        Aktarilabilir cari:
        <strong>{{ $aktarimOzeti['cari'] }}</strong>
    </p>

    <p>
        Atlanacak kayit:
        <strong>{{ $aktarimOzeti['atlanan'] }}</strong>
    </p>

    <ul>
        <li>Mevcut kayitlarin uzerine yazilmayacak.</li>
        <li>Hatali kayitlar atlanacak.</li>
        <li>Eski depo stoklari aktarilmayacak.</li>
        <li>Risk limitleri ve acilis bakiyeleri aktarilmayacak.</li>
        <li>Yeni kartlar aktif olarak olusturulacak.</li>
    </ul>

    @if($aktarimOzeti['toplam'] > 0)

    <form method="POST"
          action="{{ route('excel.aktar') }}">

        @csrf

        <input type="hidden"
               name="token"
               value="{{ $token }}">

        <label>

            <input type="checkbox"
                   name="onay"
                   value="1"
                   style="width:auto"
                   required>

            Aktarim kosullarini okudum ve onayliyorum.

        </label>

        <br><br>

        <button type="submit"
                class="btn"
                onclick="return confirm('Kayitlar veritabanina eklenecek. Emin misiniz?')">

            Onayla ve Veritabanina Aktar

        </button>

    </form>

    @else

    <p>Aktarilabilecek kayit bulunamadi.</p>

    @endif

</div>

@endsection
