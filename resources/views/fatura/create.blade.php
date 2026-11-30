@extends('erp')

@section('title', 'Fatura Oluştur')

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
            <h2>Satış Faturası Oluştur</h2>
            <p>Kesinleşmiş irsaliyeden fatura oluşturun.</p>
        </div>
        <a href="{{ route('irsaliye.show', $irsaliye->id) }}" class="btn gray">
            İrsaliyeye Dön
        </a>
    </div>
</div>

<div class="panel">
    <h3>İrsaliye Bilgileri</h3>

    <div class="grid">
        <div>
            <strong>İrsaliye No</strong>
            <p>{{ $irsaliye->irsaliye_no }}</p>
        </div>
        <div>
            <strong>Sipariş No</strong>
            <p>{{ $irsaliye->siparis->siparis_no ?? '-' }}</p>
        </div>
        <div>
            <strong>Müşteri</strong>
            <p>{{ $irsaliye->cari->unvan ?? '-' }}</p>
        </div>
        <div>
            <strong>Depo</strong>
            <p>{{ $irsaliye->depo->depo_adi ?? '-' }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Faturalanacak Ürünler</h3>

    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Ürün</th>
                    <th>Miktar</th>
                    <th>Birim Fiyat</th>
                    <th>İskonto</th>
                    <th>KDV</th>
                    <th>Satır Toplamı</th>
                </tr>
            </thead>
            <tbody>
                @foreach($irsaliye->kalemler as $kalem)
                    @php
                        $brut = (float) $kalem->miktar * (float) $kalem->birim_fiyat;
                        $iskonto = $brut * (float) $kalem->iskonto_orani / 100;
                        $net = $brut - $iskonto;
                        $kdv = $net * (float) $kalem->kdv_orani / 100;
                        $toplam = $net + $kdv;
                    @endphp
                    <tr>
                        <td>{{ $kalem->urun->urun_adi ?? '-' }}</td>
                        <td>{{ number_format((float) $kalem->miktar, 3, ',', '.') }}</td>
                        <td>{{ number_format((float) $kalem->birim_fiyat, 2, ',', '.') }}</td>
                        <td>%{{ number_format((float) $kalem->iskonto_orani, 2, ',', '.') }}</td>
                        <td>%{{ number_format((float) $kalem->kdv_orani, 2, ',', '.') }}</td>
                        <td><strong>{{ number_format($toplam, 2, ',', '.') }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p style="margin-top:12px;color:#64748b">
        Fatura tutarları irsaliye kalemlerinden hesaplanacaktır.
    </p>
</div>

<div class="panel">
    <h3>Fatura Bilgileri</h3>

    <form method="POST" action="{{ route('fatura.store', $irsaliye->id) }}">
        @csrf

        <div class="grid">
            <div>
                <label for="fatura_tarihi">Fatura Tarihi</label>
                <input
                    type="date"
                    id="fatura_tarihi"
                    name="fatura_tarihi"
                    value="{{ old('fatura_tarihi', now()->format('Y-m-d')) }}"
                    required
                >
            </div>

            <div>
                <label for="vade_tarihi">Vade Tarihi</label>
                <input
                    type="date"
                    id="vade_tarihi"
                    name="vade_tarihi"
                    value="{{ old('vade_tarihi') }}"
                >
            </div>
        </div>

        <div style="margin-top:16px">
            <label for="aciklama">Açıklama</label>
            <textarea
                id="aciklama"
                name="aciklama"
                rows="3"
                style="width:100%"
            >{{ old('aciklama') }}</textarea>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
            <button type="submit" class="btn">
                Faturayı Oluştur
            </button>
            <a href="{{ route('irsaliye.show', $irsaliye->id) }}" class="btn gray">
                Vazgeç
            </a>
        </div>
    </form>
</div>
@endsection
