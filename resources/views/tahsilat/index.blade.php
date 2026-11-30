@extends('erp')

@section('title', 'Tahsilatlar')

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
            <h2>Tahsilat Yönetimi</h2>
            <p>Müşteri tahsilatlarını, ödeme yöntemlerini ve çekleri takip edin.</p>
        </div>
        <a href="{{ route('tahsilat.create') }}" class="btn">
            Yeni Tahsilat
        </a>
    </div>
</div>

<div class="panel">
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Tahsilat No</th>
                    <th>Müşteri</th>
                    <th>Fatura No</th>
                    <th>Tarih</th>
                    <th>Yöntem</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tahsilatlar as $tahsilat)
                    <tr>
                        <td><strong>{{ $tahsilat->tahsilat_no }}</strong></td>
                        <td>{{ $tahsilat->cari->unvan ?? '-' }}</td>
                        <td>{{ $tahsilat->fatura->fatura_no ?? '-' }}</td>
                        <td>{{ $tahsilat->tarih?->format('d.m.Y') }}</td>
                        <td>
                            @php
                                $yontemler = [
                                    'nakit' => 'Nakit',
                                    'havale' => 'Havale',
                                    'eft' => 'EFT',
                                    'kredi_karti' => 'Kredi Kartı',
                                    'cek' => 'Çek',
                                ];
                            @endphp
                            {{ $yontemler[$tahsilat->yontem] ?? ucfirst($tahsilat->yontem) }}
                        </td>
                        <td>
                            <strong>
                                {{ number_format((float) $tahsilat->tutar, 2, ',', '.') }}
                                {{ $tahsilat->para_birimi }}
                            </strong>
                        </td>
                        <td>
                            @php
                                $durumlar = [
                                    'tamamlandi' => ['Tamamlandı', '#166534'],
                                    'beklemede' => ['Beklemede', '#b45309'],
                                    'iptal' => ['İptal', '#dc2626'],
                                ];
                                $durum = $durumlar[$tahsilat->durum] ?? [
                                    ucfirst($tahsilat->durum),
                                    '#475569'
                                ];
                            @endphp
                            <span style="font-weight:600;color:{{ $durum[1] }}">
                                {{ $durum[0] }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('tahsilat.show', $tahsilat->id) }}" class="btn">
                                Detay
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:25px">
                            Henüz tahsilat kaydı bulunmuyor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">
        {{ $tahsilatlar->links() }}
    </div>
</div>
@endsection
