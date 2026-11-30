@extends('erp')

@section('content')
<div class="page-header">
    <div>
        <h1>Tahsilat Detayı</h1>
        <p>{{ $tahsilat->tahsilat_no }}</p>
    </div>
    <a href="{{ route('tahsilat.index') }}" class="btn btn-secondary">
        Tahsilat Listesine Dön
    </a>
</div>

<div class="panel">
    <h3>Tahsilat Bilgileri</h3>

    <div class="detail-grid">
        <div>
            <strong>Tahsilat No</strong>
            <p>{{ $tahsilat->tahsilat_no }}</p>
        </div>

        <div>
            <strong>Cari</strong>
            <p>{{ $tahsilat->cari->unvan ?? '-' }}</p>
        </div>

        <div>
            <strong>Fatura</strong>
            <p>{{ $tahsilat->fatura->fatura_no ?? 'Faturaya bağlanmamış' }}</p>
        </div>

        <div>
            <strong>Tarih</strong>
            <p>{{ $tahsilat->tarih?->format('d.m.Y') ?? '-' }}</p>
        </div>

        <div>
            <strong>Tutar</strong>
            <p>{{ number_format((float) $tahsilat->tutar, 2, ',', '.') }}
                {{ $tahsilat->para_birimi }}</p>
        </div>

        <div>
            <strong>Yöntem</strong>
            <p>{{ strtoupper($tahsilat->yontem) }}</p>
        </div>

        <div>
            <strong>Durum</strong>
            <p>{{ $tahsilat->durum }}</p>
        </div>

        <div>
            <strong>Banka</strong>
            <p>{{ $tahsilat->banka ?: '-' }}</p>
        </div>

        <div>
            <strong>Referans No</strong>
            <p>{{ $tahsilat->referans_no ?: '-' }}</p>
        </div>

        <div>
            <strong>Açıklama</strong>
            <p>{{ $tahsilat->aciklama ?: '-' }}</p>
        </div>
    </div>
</div>

@if($tahsilat->cek)
<div class="panel">
    <h3>Çek Bilgileri</h3>

    <div class="detail-grid">
        <div>
            <strong>Çek No</strong>
            <p>{{ $tahsilat->cek->cek_no ?: '-' }}</p>
        </div>

        <div>
            <strong>Banka</strong>
            <p>{{ $tahsilat->cek->banka ?: '-' }}</p>
        </div>

        <div>
            <strong>Vade Tarihi</strong>
            <p>{{ $tahsilat->cek->vade_tarihi?->format('d.m.Y') ?? '-' }}</p>
        </div>

        <div>
            <strong>Çek Tutarı</strong>
            <p>{{ number_format((float) $tahsilat->cek->tutar, 2, ',', '.') }}
                {{ $tahsilat->para_birimi }}</p>
        </div>

        <div>
            <strong>Çek Durumu</strong>
            <p>{{ $tahsilat->cek->durum }}</p>
        </div>
    </div>
</div>
@endif

<div class="panel">
    <h3>Cari Hareketleri</h3>

    @if($tahsilat->cariHareketleri->isEmpty())
        <p>Bu tahsilat için henüz cari hareket kaydı bulunmuyor.</p>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Belge No</th>
                        <th>Açıklama</th>
                        <th>Borç</th>
                        <th>Alacak</th>
                        <th>Para Birimi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tahsilat->cariHareketleri as $hareket)
                        <tr>
                            <td>{{ $hareket->tarih?->format('d.m.Y') ?? '-' }}</td>
                            <td>{{ $hareket->belge_no }}</td>
                            <td>{{ $hareket->aciklama }}</td>
                            <td>{{ number_format((float) $hareket->borc, 2, ',', '.') }}</td>
                            <td>{{ number_format((float) $hareket->alacak, 2, ',', '.') }}</td>
                            <td>{{ $hareket->para_birimi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
