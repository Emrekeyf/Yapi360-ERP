@extends('erp')

@section('title', 'İrsaliyeler')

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
            <h2>Sevk İrsaliyeleri</h2>
            <p>Oluşturulan irsaliyeleri ve teslimat durumlarını takip edin.</p>
        </div>
        <a href="{{ route('siparis.index') }}" class="btn gray">
            Siparişlere Git
        </a>
    </div>
</div>

<div class="panel">
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>İrsaliye No</th>
                    <th>Sipariş No</th>
                    <th>Müşteri</th>
                    <th>Depo</th>
                    <th>İrsaliye Tarihi</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($irsaliyeler as $irsaliye)
                    <tr>
                        <td><strong>{{ $irsaliye->irsaliye_no }}</strong></td>
                        <td>{{ $irsaliye->siparis->siparis_no ?? '-' }}</td>
                        <td>{{ $irsaliye->cari->unvan ?? '-' }}</td>
                        <td>{{ $irsaliye->depo->depo_adi ?? '-' }}</td>
                        <td>{{ $irsaliye->irsaliye_tarihi?->format('d.m.Y') }}</td>
                        <td>
                            @php
                                $durumlar = [
                                    'taslak' => ['Taslak', '#b45309'],
                                    'kesinlesti' => ['Kesinleşti', '#166534'],
                                ];
                                $durum = $durumlar[$irsaliye->durum] ?? [
                                    ucfirst($irsaliye->durum),
                                    '#475569'
                                ];
                            @endphp

                            <span style="font-weight:600;color:{{ $durum[1] }}">
                                {{ $durum[0] }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('irsaliye.show', $irsaliye->id) }}" class="btn">
                                Detay
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px">
                            Henüz irsaliye kaydı bulunmuyor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">
        {{ $irsaliyeler->links() }}
    </div>
</div>
@endsection
