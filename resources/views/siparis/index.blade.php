@extends('erp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Satış Siparişleri</h2>
            <p class="text-muted mb-0">Oluşturulan siparişleri takip edin.</p>
        </div>
        <a href="{{ route('siparis.create') }}" class="btn btn-primary">
            + Yeni Sipariş
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Sipariş No</th>
                            <th>Müşteri</th>
                            <th>Sipariş Tarihi</th>
                            <th>Teslim Tarihi</th>
                            <th>Durum</th>
                            <th class="text-end">Genel Toplam</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siparisler as $siparis)
                            <tr>
                                <td class="fw-semibold">{{ $siparis->siparis_no }}</td>
                                <td>{{ $siparis->cari->unvan ?? 'Müşteri bulunamadı' }}</td>
                                <td>{{ $siparis->siparis_tarihi?->format('d.m.Y') }}</td>
                                <td>{{ $siparis->teslim_tarihi?->format('d.m.Y') ?? '-' }}</td>
                                <td>
                                    @php
                                        $durumRenkleri = [
                                            'beklemede' => 'warning',
                                            'onaylandi' => 'success',
                                            'tamamlandi' => 'primary',
                                            'iptal' => 'danger',
                                        ];
                                        $renk = $durumRenkleri[$siparis->durum] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $renk }}">
                                        {{ ucfirst(str_replace('_', ' ', $siparis->durum)) }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ number_format((float) $siparis->genel_toplam, 2, ',', '.') }}
                                    {{ $siparis->para_birimi }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('siparis.show', $siparis->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detay
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    Henüz sipariş kaydı bulunmuyor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $siparisler->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
