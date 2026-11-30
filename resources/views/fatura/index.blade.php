@extends('erp')

@section('title', 'Faturalar')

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
            <h2>Satış Faturaları</h2>
            <p>Kesilen faturaları, müşterileri ve ödeme durumlarını takip edin.</p>
        </div>
        <a href="{{ route('irsaliye.index') }}" class="btn gray">
            İrsaliyelere Git
        </a>
    </div>
</div>

<div class="panel">
    <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>Fatura No</th>
                    <th>Müşteri</th>
                    <th>İrsaliye No</th>
                    <th>Fatura Tarihi</th>
                    <th>Vade Tarihi</th>
                    <th>Genel Toplam</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faturalar as $fatura)
                    <tr>
                        <td><strong>{{ $fatura->fatura_no }}</strong></td>
                        <td>{{ $fatura->cari->unvan ?? '-' }}</td>
                        <td>{{ $fatura->irsaliye->irsaliye_no ?? '-' }}</td>
                        <td>{{ $fatura->fatura_tarihi?->format('d.m.Y') }}</td>
                        <td>{{ $fatura->vade_tarihi?->format('d.m.Y') ?? '-' }}</td>
                        <td>
                            <strong>
                                {{ number_format((float) $fatura->genel_toplam, 2, ',', '.') }}
                                {{ $fatura->para_birimi }}
                            </strong>
                        </td>
                        <td>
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

                            <span style="font-weight:600;color:{{ $durum[1] }}">
                                {{ $durum[0] }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('fatura.show', $fatura->id) }}" class="btn">
                                Detay
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:25px">
                            Henüz fatura kaydı bulunmuyor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">
        {{ $faturalar->links() }}
    </div>
</div>
@endsection
