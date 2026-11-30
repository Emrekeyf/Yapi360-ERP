@extends('erp')

@section('title', 'Fatura Detayı')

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
            <h2>Fatura Detayı</h2>
            <p>{{ $fatura->fatura_no }}</p>
        </div>
        <a href="{{ route('fatura.index') }}" class="btn gray">
            Fatura Listesine Dön
        </a>
    </div>
</div>

<div class="panel">
    <h3>Fatura Bilgileri</h3>

    <div class="grid">
        <div>
            <strong>Fatura No</strong>
            <p>{{ $fatura->fatura_no }}</p>
        </div>
        <div>
            <strong>Fatura Tarihi</strong>
            <p>{{ $fatura->fatura_tarihi?->format('d.m.Y') }}</p>
        </div>
        <div>
            <strong>Vade Tarihi</strong>
            <p>{{ $fatura->vade_tarihi?->format('d.m.Y') ?? 'Belirtilmedi' }}</p>
        </div>
        <div>
            <strong>Müşteri</strong>
            <p>{{ $fatura->cari->unvan ?? '-' }}</p>
        </div>
        <div>
            <strong>İrsaliye No</strong>
            <p>{{ $fatura->irsaliye->irsaliye_no ?? '-' }}</p>
        </div>
        <div>
            <strong>Durum</strong>
            @php
                $durumlar = [
                    'acik' => ['Açık', '#b45309'],
                    'odendi' => ['Ödendi', '#166534'],
                    'kismi_odendi' => ['Kısmi Ödendi', '#0369a1'],
                    'iptal' => ['İptal', '#dc2626'],
                ];
                $durum = $durumlar[$fatura->durum] ?? [
                    ucfirst($fatura->durum),
                    '#475569'
                ];
            @endphp
            <p style="font-weight:600;color:{{ $durum[1] }}">
                {{ $durum[0] }}
            </p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Fatura Kalemleri</h3>

    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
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
                @forelse($fatura->kalemler as $kalem)
                    <tr>
                        <td>{{ $kalem->urun->urun_adi ?? '-' }}</td>
                        <td>{{ number_format((float) $kalem->miktar, 3, ',', '.') }}</td>
                        <td>{{ number_format((float) $kalem->birim_fiyat, 2, ',', '.') }}</td>
                        <td>
                            {{ number_format((float) $kalem->iskonto_tutari, 2, ',', '.') }}
                            (%{{ number_format((float) $kalem->iskonto_orani, 2, ',', '.') }})
                        </td>
                        <td>%{{ number_format((float) $kalem->kdv_orani, 2, ',', '.') }}</td>
                        <td>{{ number_format((float) $kalem->kdv_tutari, 2, ',', '.') }}</td>
                        <td><strong>{{ number_format((float) $kalem->satir_toplami, 2, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:20px">
                            Fatura kalemi bulunamadı.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <h3>Fatura Özeti</h3>

    <div style="max-width:420px;margin-left:auto">
        <table>
            <tr>
                <th>Ara Toplam</th>
                <td style="text-align:right">
                    {{ number_format((float) $fatura->ara_toplam, 2, ',', '.') }}
                    {{ $fatura->para_birimi }}
                </td>
            </tr>
            <tr>
                <th>İskonto</th>
                <td style="text-align:right">
                    {{ number_format((float) $fatura->iskonto_tutari, 2, ',', '.') }}
                    {{ $fatura->para_birimi }}
                </td>
            </tr>
            <tr>
                <th>KDV</th>
                <td style="text-align:right">
                    {{ number_format((float) $fatura->kdv_tutari, 2, ',', '.') }}
                    {{ $fatura->para_birimi }}
                </td>
            </tr>
            <tr>
                <th>Genel Toplam</th>
                <td style="text-align:right;font-weight:700">
                    {{ number_format((float) $fatura->genel_toplam, 2, ',', '.') }}
                    {{ $fatura->para_birimi }}
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="panel">
    <h3>Tahsilat Bilgileri</h3>

    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Tahsilat No</th>
                    <th>Tarih</th>
                    <th>Yöntem</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fatura->tahsilatlar as $tahsilat)
                    <tr>
                        <td>{{ $tahsilat->tahsilat_no }}</td>
                        <td>{{ $tahsilat->tarih?->format('d.m.Y') }}</td>
                        <td>{{ strtoupper($tahsilat->yontem) }}</td>
                        <td>
                            {{ number_format((float) $tahsilat->tutar, 2, ',', '.') }}
                            {{ $tahsilat->para_birimi }}
                        </td>
                        <td>{{ $tahsilat->durum }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:20px">
                            Bu faturaya bağlı tahsilat bulunmuyor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($fatura->aciklama)
    <div class="panel">
        <h3>Açıklama</h3>
        <p>{{ $fatura->aciklama }}</p>
    </div>
@endif
@endsection
