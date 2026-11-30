@extends('erp')

@section('content')
<div class="page-header">
    <div>
        <h1>Çek Portföyü</h1>
        <p>Alınan çekleri, vade tarihlerini ve durumlarını takip edin.</p>
    </div>
    <a href="{{ route('tahsilat.index') }}" class="btn gray">
        Tahsilatlara Dön
    </a>
</div>

<div class="panel">
    <div class="filters">
        <strong>Toplam kayıt: {{ $cekler->total() }}</strong>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Çek No</th>
                    <th>Müşteri</th>
                    <th>Fatura</th>
                    <th>Banka</th>
                    <th>Vade Tarihi</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cekler as $cek)
                    <tr>
                        <td>{{ $cek->cek_no ?: '-' }}</td>
                        <td>{{ $cek->tahsilat->cari->unvan ?? '-' }}</td>
                        <td>{{ $cek->tahsilat->fatura->fatura_no ?? '-' }}</td>
                        <td>{{ $cek->banka ?: '-' }}</td>
                        <td>{{ $cek->vade_tarihi?->format('d.m.Y') ?? '-' }}</td>
                        <td>
                            {{ number_format((float) $cek->tutar, 2, ',', '.') }}
                            {{ $cek->tahsilat->para_birimi ?? '' }}
                        </td>
                        <td>{{ $cek->durum }}</td>
                        <td>
                            <a href="{{ route('cek.show', $cek->id) }}" class="btn">
                                Detay
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Henüz çek kaydı bulunmuyor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $cekler->links() }}
</div>
@endsection
