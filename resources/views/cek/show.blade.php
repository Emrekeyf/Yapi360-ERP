@extends('erp')

@section('content')
<div class="page-header">
    <div>
        <h1>Çek Detayı</h1>
        <p>{{ $cek->cek_no ?: 'Çek kaydı' }}</p>
    </div>

    <a href="{{ route('cek.index') }}" class="btn gray">
        Çek Portföyüne Dön
    </a>
</div>

@if($cek->durum === 'portfoyde')
<div class="panel">
    <h3>Çek İşlemleri</h3>

    <p>Bu çek için aşağıdaki işlemlerden birini seçebilirsiniz.</p>

    <form method="POST"
          action="{{ route('cek.tahsil-et', $cek->id) }}"
          style="display:inline-block;margin-right:10px"
          onsubmit="return confirm('Çek tahsil edildi olarak işaretlensin mi?');">
        @csrf
        <button type="submit" class="btn">
            Tahsil Edildi
        </button>
    </form>

    <form method="POST"
          action="{{ route('cek.karsiliksiz', $cek->id) }}"
          style="display:inline-block"
          onsubmit="return confirm('Çek karşılıksız olarak işaretlensin mi?');">
        @csrf
        <button type="submit" class="btn gray">
            Karşılıksız
        </button>
    </form>
</div>
@endif

<div class="panel">
    <h3>Çek Bilgileri</h3>

    <div class="grid">
        <div>
            <strong>Çek Numarası</strong>
            <p>{{ $cek->cek_no ?: '-' }}</p>
        </div>

        <div>
            <strong>Müşteri</strong>
            <p>{{ $cek->tahsilat->cari->unvan ?? '-' }}</p>
        </div>

        <div>
            <strong>İlişkili Fatura</strong>
            <p>{{ $cek->tahsilat->fatura->fatura_no ?? 'Faturaya bağlanmamış' }}</p>
        </div>

        <div>
            <strong>Banka</strong>
            <p>{{ $cek->banka ?: '-' }}</p>
        </div>

        <div>
            <strong>Vade Tarihi</strong>
            <p>{{ $cek->vade_tarihi?->format('d.m.Y') ?? '-' }}</p>
        </div>

        <div>
            <strong>Çek Tutarı</strong>
            <p>
                {{ number_format((float) $cek->tutar, 2, ',', '.') }}
                {{ $cek->tahsilat->para_birimi ?? '' }}
            </p>
        </div>

        <div>
            <strong>Çek Durumu</strong>
            <p>{{ $cek->durum }}</p>
        </div>

        <div>
            <strong>Bağlı Tahsilat No</strong>
            <p>{{ $cek->tahsilat->tahsilat_no ?? '-' }}</p>
        </div>

        <div>
            <strong>Tahsilat Durumu</strong>
            <p>{{ $cek->tahsilat->durum ?? '-' }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Açıklama</h3>
    <p>{{ $cek->tahsilat->aciklama ?? '-' }}</p>
</div>
@endsection
