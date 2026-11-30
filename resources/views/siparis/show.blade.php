@extends('erp')

@section('title', 'Sipariş Detayı')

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
            <h2>Sipariş Detayı</h2>
            <p>{{ $sipari->siparis_no }}</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="{{ route('siparis.index') }}" class="btn gray">Sipariş Listesi</a>
            <button onclick="window.print()" class="btn">Yazdır</button>
        </div>
    </div>

    @if($sipari->durum === 'beklemede' && $sipari->depo_id)
        <hr style="margin:16px 0">
        <form method="POST" action="{{ route('siparis.onayla', $sipari->id) }}"
              onsubmit="return confirm('Siparişi onaylamak istediğinize emin misiniz? Bu işlem stok düşürmez.');">
            @csrf
            <button type="submit" class="btn">Siparişi Onayla</button>
        </form>
        <small>Onaylama işlemi stok miktarını değiştirmez. Stok, irsaliye kesinleştirildiğinde düşer.</small>

    @elseif($sipari->durum === 'beklemede')
        <p style="color:#b45309"><strong>Bu siparişin çıkış deposu seçilmediği için onaylanamaz.</strong></p>

    @elseif(in_array($sipari->durum, ['onaylandi', 'kismi_teslim'], true))
        <hr style="margin:16px 0">
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <a href="{{ route('irsaliye.create', $sipari->id) }}" class="btn">
                + Yeni İrsaliye Oluştur
            </a>
            <a href="{{ route('irsaliye.index') }}" class="btn gray">
                İrsaliyeleri Görüntüle
            </a>
        </div>
        <small>Yalnızca bu irsaliyede teslim edilen miktar stoktan düşülür.</small>

    @elseif($sipari->durum === 'teslim_edildi')
        <p style="color:#166534"><strong>Siparişin tüm ürünleri teslim edilmiştir.</strong></p>
        <a href="{{ route('irsaliye.index') }}" class="btn gray">İrsaliyeleri Görüntüle</a>
    @endif
</div>

<div class="panel">
    <h3>Genel Bilgiler</h3>

    <div class="grid">
        <div>
            <small>Sipariş Numarası</small>
            <p><strong>{{ $sipari->siparis_no }}</strong></p>
        </div>
        <div>
            <small>Müşteri</small>
            <p><strong>{{ $sipari->cari->unvan ?? '-' }}</strong></p>
        </div>
        <div>
            <small>Çıkış Deposu</small>
            <p><strong>{{ $sipari->depo->depo_adi ?? '-' }}</strong></p>
        </div>
        <div>
            <small>Sipariş Tarihi</small>
            <p>{{ $sipari->siparis_tarihi?->format('d.m.Y') }}</p>
        </div>
        <div>
            <small>Teslim Tarihi</small>
            <p>{{ $sipari->teslim_tarihi?->format('d.m.Y') ?? '-' }}</p>
        </div>
        <div>
            <small>Durum</small>
            <p><strong>{{ ucfirst(str_replace('_', ' ', $sipari->durum)) }}</strong></p>
        </div>
        <div>
            <small>Para Birimi</small>
            <p>{{ $sipari->para_birimi }}</p>
        </div>
        <div>
            <small>Açıklama</small>
            <p>{{ $sipari->aciklama ?: '-' }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Sipariş Kalemleri</h3>

    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Stok Kodu</th>
                    <th>Ürün</th>
                    <th>Miktar</th>
                    <th>Birim Fiyat</th>
                    <th>İskonto</th>
                    <th>KDV Oranı</th>
                    <th>KDV Tutarı</th>
                    <th>Satır Toplamı</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sipari->kalemler as $kalem)
                    <tr>
                        <td>{{ $kalem->urun->stok_kodu ?? '-' }}</td>
                        <td>{{ $kalem->urun->urun_adi ?? '-' }}</td>
                        <td>{{ number_format((float)$kalem->miktar, 3, ',', '.') }}</td>
                        <td>{{ number_format((float)$kalem->birim_fiyat, 2, ',', '.') }}</td>
                        <td>{{ number_format((float)$kalem->iskonto_tutari, 2, ',', '.') }}</td>
                        <td>%{{ number_format((float)$kalem->kdv_orani, 2, ',', '.') }}</td>
                        <td>{{ number_format((float)$kalem->kdv_tutari, 2, ',', '.') }}</td>
                        <td><strong>{{ number_format((float)$kalem->satir_toplami, 2, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Sipariş kalemi bulunamadı.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel" style="max-width:500px;margin-left:auto">
    <h3>Sipariş Özeti</h3>

    <div class="filters" style="justify-content:space-between">
        <span>Ara Toplam</span>
        <strong>{{ number_format((float)$sipari->ara_toplam, 2, ',', '.') }} {{ $sipari->para_birimi }}</strong>
    </div>

    <div class="filters" style="justify-content:space-between">
        <span>İskonto</span>
        <strong>{{ number_format((float)$sipari->iskonto_tutari, 2, ',', '.') }} {{ $sipari->para_birimi }}</strong>
    </div>

    <div class="filters" style="justify-content:space-between">
        <span>KDV</span>
        <strong>{{ number_format((float)$sipari->kdv_tutari, 2, ',', '.') }} {{ $sipari->para_birimi }}</strong>
    </div>

    <hr>

    <div class="filters" style="justify-content:space-between;font-size:20px">
        <strong>Genel Toplam</strong>
        <strong>{{ number_format((float)$sipari->genel_toplam, 2, ',', '.') }} {{ $sipari->para_birimi }}</strong>
    </div>
</div>
@endsection
