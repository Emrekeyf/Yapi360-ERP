@extends('erp')

@section('title', 'İrsaliye Detayı')

@section('content')
@if(session('success'))
    <div class="panel" style="border-left:4px solid #16a34a;color:#166534">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="panel" style="border-left:4px solid #dc2626;color:#991b1b">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
        <div>
            <h2>İrsaliye Detayı</h2>
            <p>{{ $irsaliye->irsaliye_no }}</p>
        </div>

        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('irsaliye.index') }}" class="btn gray">İrsaliye Listesi</a>
            <button onclick="window.print()" class="btn">Yazdır</button>
        </div>
    </div>

    @if($irsaliye->durum === 'taslak')
        <hr style="margin:16px 0">

        <form method="POST"
              action="{{ route('irsaliye.kesinlestir', $irsaliye->id) }}"
              onsubmit="return confirm('İrsaliyeyi kesinleştirmek ve teslim edilen miktarları stoktan düşmek istediğinize emin misiniz? Bu işlem geri alınamaz.');">
            @csrf

            <button type="submit" class="btn">
                İrsaliyeyi Kesinleştir ve Stoktan Düş
            </button>
        </form>

        <small>Kesinleştirme sonrasında stok hareketi irsaliye numarasıyla kaydedilir.</small>
    @else
        <p style="color:#166534">
            <strong>Bu irsaliye kesinleştirilmiştir. Stok çıkışı işlenmiştir.</strong>
        </p>

        @php
            $mevcutFatura = \App\Models\Fatura::where('irsaliye_id', $irsaliye->id)->first();
        @endphp

        <hr style="margin:16px 0">

        @if($mevcutFatura)
            <div style="color:#166534;margin-bottom:12px">
                <strong>Bu irsaliye zaten faturalanmıştır.</strong>
                <p>Fatura No: {{ $mevcutFatura->fatura_no }}</p>
            </div>

            <a href="{{ route('fatura.show', $mevcutFatura->id) }}" class="btn">
                Faturayı Görüntüle
            </a>
        @else
            <a href="{{ route('fatura.create', $irsaliye->id) }}"
               class="btn"
               onclick="return confirm('Bu kesinleşmiş irsaliyeden fatura oluşturmak istiyor musunuz?')">
                Fatura Oluştur
            </a>
        @endif
    @endif
</div>

<div class="panel">
    <h3>Genel Bilgiler</h3>

    <div class="grid">
        <div>
            <small>İrsaliye Numarası</small>
            <p><strong>{{ $irsaliye->irsaliye_no }}</strong></p>
        </div>

        <div>
            <small>Sipariş Numarası</small>
            <p>
                <a href="{{ route('siparis.show', $irsaliye->siparis_id) }}">
                    {{ $irsaliye->siparis->siparis_no ?? '-' }}
                </a>
            </p>
        </div>

        <div>
            <small>Müşteri</small>
            <p><strong>{{ $irsaliye->cari->unvan ?? '-' }}</strong></p>
        </div>

        <div>
            <small>Çıkış Deposu</small>
            <p><strong>{{ $irsaliye->depo->depo_adi ?? '-' }}</strong></p>
        </div>

        <div>
            <small>İrsaliye Tarihi</small>
            <p>{{ $irsaliye->irsaliye_tarihi?->format('d.m.Y') }}</p>
        </div>

        <div>
            <small>Durum</small>
            <p><strong>{{ ucfirst(str_replace('_', ' ', $irsaliye->durum)) }}</strong></p>
        </div>

        <div>
            <small>Açıklama</small>
            <p>{{ $irsaliye->aciklama ?: '-' }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Teslim Edilen Ürünler</h3>

    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Stok Kodu</th>
                    <th>Ürün</th>
                    <th>Teslim Miktarı</th>
                    <th>Birim Fiyat</th>
                    <th>İskonto</th>
                    <th>KDV</th>
                    <th>Satır Toplamı</th>
                </tr>
            </thead>

            <tbody>
                @forelse($irsaliye->kalemler as $kalem)
                    <tr>
                        <td>{{ $kalem->urun->stok_kodu ?? '-' }}</td>
                        <td>{{ $kalem->urun->urun_adi ?? '-' }}</td>
                        <td>{{ number_format((float)$kalem->miktar, 3, ',', '.') }}</td>
                        <td>{{ number_format((float)$kalem->birim_fiyat, 2, ',', '.') }}</td>
                        <td>{{ number_format((float)$kalem->iskonto_tutari, 2, ',', '.') }}</td>
                        <td>
                            %{{ number_format((float)$kalem->kdv_orani, 2, ',', '.') }}
                            ({{ number_format((float)$kalem->kdv_tutari, 2, ',', '.') }})
                        </td>
                        <td>
                            <strong>{{ number_format((float)$kalem->satir_toplami, 2, ',', '.') }}</strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">İrsaliye kalemi bulunamadı.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel" style="max-width:500px;margin-left:auto">
    <h3>İrsaliye Özeti</h3>

    @php
        $araToplam = 0;
        $iskontoToplami = 0;
        $kdvToplami = 0;
        $genelToplam = 0;

        foreach ($irsaliye->kalemler as $kalem) {
            $araToplam += (float)$kalem->miktar * (float)$kalem->birim_fiyat;
            $iskontoToplami += (float)$kalem->iskonto_tutari;
            $kdvToplami += (float)$kalem->kdv_tutari;
            $genelToplam += (float)$kalem->satir_toplami;
        }

        $paraBirimi = $irsaliye->siparis->para_birimi ?? 'TRY';
    @endphp

    <div class="filters" style="justify-content:space-between">
        <span>Ara Toplam</span>
        <strong>{{ number_format($araToplam, 2, ',', '.') }} {{ $paraBirimi }}</strong>
    </div>

    <div class="filters" style="justify-content:space-between">
        <span>İskonto</span>
        <strong>{{ number_format($iskontoToplami, 2, ',', '.') }} {{ $paraBirimi }}</strong>
    </div>

    <div class="filters" style="justify-content:space-between">
        <span>KDV</span>
        <strong>{{ number_format($kdvToplami, 2, ',', '.') }} {{ $paraBirimi }}</strong>
    </div>

    <hr>

    <div class="filters" style="justify-content:space-between;font-size:20px">
        <strong>Genel Toplam</strong>
        <strong>{{ number_format($genelToplam, 2, ',', '.') }} {{ $paraBirimi }}</strong>
    </div>
</div>
@endsection
