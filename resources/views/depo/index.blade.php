
@extends('erp')

@section('title','Depo Yönetimi')

@section('content')

<h1>Depo Yönetimi</h1>
<p>Merkez ve şantiye depolarının yönetimi</p>

<a class="btn" href="{{ route('depo.create') }}">+ Yeni Depo Ekle</a>

<br><br>

<div class="cards">
    <div class="card">
        <h3>Toplam Depo</h3>
        <div class="number">{{ $toplamDepo }}</div>
    </div>
    <div class="card">
        <h3>Aktif Depo</h3>
        <div class="number active">{{ $aktifDepo }}</div>
    </div>
    <div class="card">
        <h3>Pasif Depo</h3>
        <div class="number passive">{{ $pasifDepo }}</div>
    </div>
</div>

<div class="panel">

    <form class="filters" method="GET" action="{{ route('depo.index') }}">
        <input name="arama" value="{{ request('arama') }}"
               placeholder="Depo kodu, adı, il veya sorumlu">

        <select name="durum">
            <option value="">Tüm Durumlar</option>
            <option value="1" @selected(request('durum') === '1')>Aktif</option>
            <option value="0" @selected(request('durum') === '0')>Pasif</option>
        </select>

        <button class="btn">Ara / Filtrele</button>
        <a class="btn gray" href="{{ route('depo.index') }}">Temizle</a>
    </form>

    <h2>Depo Listesi</h2>
    <p>{{ $depolar->total() }} depo bulundu.</p>

    <table>
        <thead>
            <tr>
                <th>Depo Kodu</th>
                <th>Depo Adı</th>
                <th>İl / İlçe</th>
                <th>Sorumlu</th>
                <th>Telefon</th>
                <th>Stoklu Ürün Çeşidi</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse($depolar as $depo)
                <tr>
                    <td>{{ $depo->depo_kodu }}</td>
                    <td>{{ $depo->depo_adi }}</td>
                    <td>{{ $depo->il ?? '-' }} / {{ $depo->ilce ?? '-' }}</td>
                    <td>{{ $depo->sorumlu ?? '-' }}</td>
                    <td>{{ $depo->telefon ?? '-' }}</td>
                    <td>{{ $depo->stoklu_urun_sayisi }}</td>
                    <td class="{{ $depo->aktif ? 'active' : 'passive' }}">
                        {{ $depo->aktif ? 'Aktif' : 'Pasif' }}
                    </td>
                    <td>
                        <a class="btn" href="{{ route('depo.show',$depo) }}">Detay</a>
                        <a class="btn gray" href="{{ route('depo.edit',$depo) }}">Düzenle</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Depo bulunamadı.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($depolar->previousPageUrl())
        <a class="btn" href="{{ $depolar->previousPageUrl() }}">Önceki</a>
    @endif

    Sayfa {{ $depolar->currentPage() }} / {{ $depolar->lastPage() }}

    @if($depolar->nextPageUrl())
        <a class="btn" href="{{ $depolar->nextPageUrl() }}">Sonraki</a>
    @endif

</div>
@endsection
