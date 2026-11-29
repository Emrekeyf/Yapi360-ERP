
@extends('erp')

@section('title','Depo Detayı')

@section('content')

<h1>{{ $depo->depo_adi }}</h1>

<a class="btn" href="{{ route('depo.index') }}">Depo Listesi</a>
<a class="btn gray" href="{{ route('depo.edit',$depo) }}">Düzenle</a>

<br><br>

<div class="panel">

    <h2>Depo Bilgileri</h2>

    <div class="grid">
        <div><strong>Depo Kodu</strong><p>{{ $depo->depo_kodu }}</p></div>
        <div><strong>İl / İlçe</strong><p>{{ $depo->il }} / {{ $depo->ilce }}</p></div>
        <div><strong>Sorumlu</strong><p>{{ $depo->sorumlu ?? '-' }}</p></div>
        <div><strong>Telefon</strong><p>{{ $depo->telefon ?? '-' }}</p></div>
        <div><strong>Adres</strong><p>{{ $depo->adres ?? '-' }}</p></div>
        <div><strong>Durum</strong><p>{{ $depo->aktif ? 'Aktif' : 'Pasif' }}</p></div>
    </div>

</div>

<div class="panel">

    <h2>Depodaki Ürünler</h2>

    <table>
        <thead>
            <tr>
                <th>Stok Kodu</th>
                <th>Ürün Adı</th>
                <th>Miktar</th>
                <th>Birim</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stoklar as $stok)
                <tr>
                    <td>{{ $stok->urun?->stok_kodu ?? '-' }}</td>
                    <td>{{ $stok->urun?->urun_adi ?? '-' }}</td>
                    <td>{{ number_format($stok->miktar,3,',','.') }}</td>
                    <td>{{ $stok->urun?->birim ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Bu depoda stok kaydı bulunmuyor.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($stoklar->previousPageUrl())
        <a class="btn" href="{{ $stoklar->previousPageUrl() }}">Önceki</a>
    @endif

    Sayfa {{ $stoklar->currentPage() }} / {{ $stoklar->lastPage() }}

    @if($stoklar->nextPageUrl())
        <a class="btn" href="{{ $stoklar->nextPageUrl() }}">Sonraki</a>
    @endif

</div>
@endsection
