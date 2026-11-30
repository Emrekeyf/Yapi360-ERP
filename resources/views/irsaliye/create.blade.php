@extends('erp')

@section('title', 'Yeni İrsaliye')

@section('content')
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
            <h2>Yeni Sevk İrsaliyesi</h2>
            <p>Sipariş: <strong>{{ $sipari->siparis_no }}</strong></p>
        </div>
        <a href="{{ route('siparis.show', $sipari->id) }}" class="btn gray">
            Siparişe Dön
        </a>
    </div>
</div>

<div class="panel">
    <h3>Sipariş Bilgileri</h3>
    <div class="grid">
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
            <small>Para Birimi</small>
            <p>{{ $sipari->para_birimi }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Teslimat Miktarları</h3>
    <p>Bu irsaliyede teslim edeceğiniz miktarları girin. Kalan miktarlar sonraki irsaliyelerde teslim edilebilir.</p>

    <form method="POST" action="{{ route('irsaliye.store', $sipari->id) }}">
        @csrf

        <div class="grid" style="margin-bottom:18px">
            <div>
                <label for="irsaliye_tarihi">İrsaliye Tarihi</label>
                <input
                    type="date"
                    id="irsaliye_tarihi"
                    name="irsaliye_tarihi"
                    value="{{ old('irsaliye_tarihi', now()->format('Y-m-d')) }}"
                    required
                >
            </div>
            <div>
                <label for="aciklama">Açıklama</label>
                <input
                    type="text"
                    id="aciklama"
                    name="aciklama"
                    value="{{ old('aciklama') }}"
                    placeholder="Teslimat açıklaması"
                >
            </div>
        </div>

        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Stok Kodu</th>
                        <th>Ürün</th>
                        <th>Sipariş Miktarı</th>
                        <th>Önceki Teslimat</th>
                        <th>Kalan</th>
                        <th>Bu İrsaliye</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sipari->kalemler as $kalem)
                        <tr>
                            <td>{{ $kalem->urun->stok_kodu ?? '-' }}</td>
                            <td>{{ $kalem->urun->urun_adi ?? '-' }}</td>
                            <td>{{ number_format((float)$kalem->miktar, 3, ',', '.') }}</td>
                            <td>{{ number_format($kalem->teslim_edilen, 3, ',', '.') }}</td>
                            <td>
                                <strong>{{ number_format($kalem->kalan_miktar, 3, ',', '.') }}</strong>
                            </td>
                            <td style="min-width:130px">
                                <input
                                    type="number"
                                    name="miktarlar[{{ $kalem->id }}]"
                                    min="0"
                                    max="{{ $kalem->kalan_miktar }}"
                                    step="0.001"
                                    value="{{ old('miktarlar.' . $kalem->id, 0) }}"
                                    style="width:110px"
                                    {{ $kalem->kalan_miktar <= 0 ? 'disabled' : '' }}
                                >
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px">
            <button type="submit" class="btn">
                İrsaliye Taslağı Oluştur
            </button>
            <a href="{{ route('siparis.show', $sipari->id) }}" class="btn gray">
                Vazgeç
            </a>
        </div>

        <p style="margin-top:14px;color:#64748b">
            Bilgi: Taslak oluşturmak stok miktarını değiştirmez. Stok çıkışı yalnızca irsaliye kesinleştirildiğinde yapılır.
        </p>
    </form>
</div>
@endsection
