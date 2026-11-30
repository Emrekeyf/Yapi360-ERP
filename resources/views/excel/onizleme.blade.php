@extends('erp')

@section('title', 'Excel Analiz Raporu')

@section('content')

<div class="panel">
    <h1>Excel Analiz Raporu</h1>

    <p>Dosya: <strong>{{ $dosyaAdi }}</strong></p>

    <a class="btn gray" href="{{ route('excel.index') }}">Yeni Dosya Yükle</a>

    <div class="cards">
        <div class="card">
            <h3>Toplam Kayıt</h3>
            <div class="number">{{ array_sum(array_column($raporlar, 'toplam')) }}</div>
        </div>

        <div class="card">
            <h3>Aktarılabilir Ürün</h3>
            <div class="number">{{ $aktarimOzeti['urun'] }}</div>
        </div>

        <div class="card">
            <h3>Aktarılabilir Cari</h3>
            <div class="number">{{ $aktarimOzeti['cari'] }}</div>
        </div>

        <div class="card">
            <h3>Toplam Aktarılabilir</h3>
            <div class="number" style="color:#15803d">{{ $aktarimOzeti['toplam'] }}</div>
        </div>

        <div class="card">
            <h3>Atlanacak Kayıt</h3>
            <div class="number" style="color:#dc2626">{{ $aktarimOzeti['atlanan'] }}</div>
        </div>

        <div class="card">
            <h3>Stok Uyarılı Kayıt</h3>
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
        İlk Kontrol Başarılı: {{ $rapor['sorunsuz'] }} |
        Hatalı: {{ $rapor['hatali'] }} |
        Stok Uyarılı: {{ $rapor['uyarili'] }}
    </p>

    <p>
        <strong>Hata sınıflandırması:</strong>
        Bir kayıt birden fazla hata türüne dahil olabilir.
        Bu nedenle aşağıdaki sayılar birbirine eklenmemelidir.
    </p>

    <div class="cards">
        <div class="card">
            <h3>Veritabanında Mevcut</h3>
            <div class="number" style="color:#d97706">
                {{ $rapor['veritabaninda_mevcut'] ?? 0 }}
            </div>
        </div>

        <div class="card">
            <h3>Excel İçinde Mükerrer</h3>
            <div class="number" style="color:#dc2626">
                {{ $rapor['excel_mukerrer'] ?? 0 }}
            </div>
        </div>

        <div class="card">
            <h3>Diğer Veri Hataları</h3>
            <div class="number" style="color:#7c3aed">
                {{ $rapor['diger_hata'] ?? 0 }}
            </div>
        </div>
    </div>

    <details>
        <summary>Veritabanında Zaten Bulunan Kayıtlar ({{ $rapor['veritabaninda_mevcut'] ?? 0 }})</summary>
        <table>
            <thead>
                <tr>
                    <th>Satır</th>
                    <th>Kod</th>
                    <th>İsim</th>
                    <th>Açıklama</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rapor['kayitlar'] as $kayit)
                    @if($kayit['durumlar']['veritabaninda_mevcut'] ?? false)
                        <tr>
                            <td>{{ $kayit['satir_no'] }}</td>
                            <td>{{ $kayit['kod'] }}</td>
                            <td>{{ $kayit['isim'] }}</td>
                            <td>Bu kod veritabanında zaten mevcut.</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </details>

    <details>
        <summary>Excel Dosyasındaki Mükerrer Kayıtlar ({{ $rapor['excel_mukerrer'] ?? 0 }})</summary>
        <table>
            <thead>
                <tr>
                    <th>Satır</th>
                    <th>Kod</th>
                    <th>İsim</th>
                    <th>Açıklama</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rapor['kayitlar'] as $kayit)
                    @if($kayit['durumlar']['excel_mukerrer'] ?? false)
                        <tr>
                            <td>{{ $kayit['satir_no'] }}</td>
                            <td>{{ $kayit['kod'] }}</td>
                            <td>{{ $kayit['isim'] }}</td>
                            <td style="color:#dc2626">Excel içerisinde aynı kod birden fazla kez bulunuyor.</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </details>

    <details>
        <summary>Diğer Veri Doğrulama Hataları ({{ $rapor['diger_hata'] ?? 0 }})</summary>
        <table>
            <thead>
                <tr>
                    <th>Satır</th>
                    <th>Kod</th>
                    <th>İsim</th>
                    <th>Hata</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rapor['kayitlar'] as $kayit)
                    @if(!empty($kayit['durumlar']['diger_hatalar']))
                        <tr>
                            <td>{{ $kayit['satir_no'] }}</td>
                            <td>{{ $kayit['kod'] }}</td>
                            <td>{{ $kayit['isim'] }}</td>
                            <td style="color:#7c3aed">
                                {{ implode(' | ', $kayit['durumlar']['diger_hatalar']) }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </details>

    <details>
        <summary>Stok Uyarıları ({{ $rapor['uyarili'] }})</summary>
        <table>
            <thead>
                <tr>
                    <th>Satır</th>
                    <th>Kod</th>
                    <th>İsim</th>
                    <th>Uyarı</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rapor['kayitlar'] as $kayit)
                    @if(!empty($kayit['uyarilar']))
                        <tr>
                            <td>{{ $kayit['satir_no'] }}</td>
                            <td>{{ $kayit['kod'] }}</td>
                            <td>{{ $kayit['isim'] }}</td>
                            <td style="color:#d97706">{{ implode(' | ', $kayit['uyarilar']) }}</td>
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
            <h2>Excel Dosyası Notları</h2>
            @foreach($sayfa['kayitlar'] as $kayit)
                <p>{{ $kayit['veriler'][0] ?? '' }}</p>
            @endforeach
        </div>
    @endif
@endforeach

<div class="panel">
    <h2>Veritabanı Aktarım Onayı</h2>

    <div class="success">
        Analiz tamamlandı. Henüz veritabanına kayıt eklenmedi.
    </div>

    <p>Aktarılabilir ürün: <strong>{{ $aktarimOzeti['urun'] }}</strong></p>
    <p>Aktarılabilir cari: <strong>{{ $aktarimOzeti['cari'] }}</strong></p>
    <p>Atlanacak kayıt: <strong>{{ $aktarimOzeti['atlanan'] }}</strong></p>

    <h3>Aktarım Koşulları</h3>
    <ul>
        <li>Mevcut kayıtların üzerine otomatik olarak yazılmayacak.</li>
        <li>Hatalı ve mükerrer kayıtlar aktarılmayacak.</li>
        <li>Eski depo stokları, doğrulukları teyit edilmediği için aktarılmayacak.</li>
        <li>Risk limitleri aktarılmayacak.</li>
        <li>Yeni cari ve ürün kartları doğrulama kontrollerinden geçtikten sonra oluşturulacak.</li>
        <li>Açılış bakiyeleri 31.12.2025 tarihi esas alınarak ayrı bir eşleştirme ve kontrol işlemine tabi tutulacak.</li>
        <li>Mevcut cari bakiyeleri, doğrulanmadan değiştirilmeyecek.</li>
    </ul>

    @if($aktarimOzeti['toplam'] > 0)
        <form method="POST" action="{{ route('excel.aktar') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label>
                <input
                    type="checkbox"
                    name="onay"
                    value="1"
                    style="width:auto"
                    required
                >
                Aktarım koşullarını okudum ve onaylıyorum.
            </label>

            <br><br>

            <button
                type="submit"
                class="btn"
                onclick="return confirm('Kayıtlar veritabanına eklenecek. Emin misiniz?')"
            >
                Onayla ve Veritabanına Aktar
            </button>
        </form>
    @else
        <p>Aktarılabilecek yeni kayıt bulunamadı. Mevcut kayıtlar ve açılış bakiyeleri için ayrı kontrol gereklidir.</p>
    @endif
</div>

@endsection
