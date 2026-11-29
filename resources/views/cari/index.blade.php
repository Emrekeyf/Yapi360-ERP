
@extends('erp')

@section('title','Cari Yönetimi')

@section('content')

<h1>Cari Yönetimi</h1>
<p>Müşteri ve tedarikçi kayıtlarının merkezi yönetimi</p>

<a class="btn" href="{{ route('cari.create') }}">+ Yeni Cari Ekle</a>

<br><br>

<div class="cards">
    <div class="card"><h3>Toplam Cari</h3><div class="number">{{ $toplamCari }}</div></div>
    <div class="card"><h3>Aktif Cari</h3><div class="number active">{{ $aktifCari }}</div></div>
    <div class="card"><h3>Pasif Cari</h3><div class="number passive">{{ $pasifCari }}</div></div>
    <div class="card"><h3>Müşteri</h3><div class="number">{{ $musteriSayisi }}</div></div>
    <div class="card"><h3>Tedarikçi</h3><div class="number">{{ $tedarikciSayisi }}</div></div>
</div>

<div class="panel">

    <form class="filters" method="GET" action="{{ route('cari.index') }}">

        <input name="arama" value="{{ request('arama') }}"
               placeholder="Cari kodu, unvan, vergi no, telefon">

        <select name="tip">
            <option value="">Tüm Cari Tipleri</option>
            <option value="musteri" @selected(request('tip')==='musteri')>Müşteri</option>
            <option value="tedarikci" @selected(request('tip')==='tedarikci')>Tedarikçi</option>
            <option value="her_ikisi" @selected(request('tip')==='her_ikisi')>Her İkisi</option>
        </select>

        <select name="durum">
            <option value="">Tüm Durumlar</option>
            <option value="1" @selected(request('durum')==='1')>Aktif</option>
            <option value="0" @selected(request('durum')==='0')>Pasif</option>
        </select>

        <button class="btn">Ara / Filtrele</button>
        <a class="btn gray" href="{{ route('cari.index') }}">Temizle</a>

    </form>

    <h2>Cari Listesi</h2>
    <p>{{ $cariler->total() }} cari bulundu.</p>

    <table>
        <thead>
            <tr>
                <th>Cari Kodu</th>
                <th>Unvan</th>
                <th>Tip</th>
                <th>Telefon</th>
                <th>İl</th>
                <th>Açılış Bakiyesi</th>
                <th>Durum</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cariler as $cari)
                <tr>
                    <td>{{ $cari->cari_kodu }}</td>
                    <td>{{ $cari->unvan }}</td>
                    <td>{{ ['musteri'=>'Müşteri','tedarikci'=>'Tedarikçi','her_ikisi'=>'Her İkisi'][$cari->cari_tipi] }}</td>
                    <td>{{ $cari->telefon ?? '-' }}</td>
                    <td>{{ $cari->il ?? '-' }}</td>
                    <td>
                        @if($cari->acilis_bakiyesi !== null)
                            {{ number_format($cari->acilis_bakiyesi,2,',','.') }}
                            {{ $cari->doviz }} {{ $cari->bakiye_yonu }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="{{ $cari->aktif ? 'active' : 'passive' }}">
                        {{ $cari->aktif ? 'Aktif' : 'Pasif' }}
                    </td>
                    <td>
                        <a class="btn" href="{{ route('cari.show',$cari) }}">Detay</a>
                        <a class="btn gray" href="{{ route('cari.edit',$cari) }}">Düzenle</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Cari bulunamadı.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($cariler->previousPageUrl())
        <a class="btn" href="{{ $cariler->previousPageUrl() }}">Önceki</a>
    @endif

    Sayfa {{ $cariler->currentPage() }} / {{ $cariler->lastPage() }}

    @if($cariler->nextPageUrl())
        <a class="btn" href="{{ $cariler->nextPageUrl() }}">Sonraki</a>
    @endif

</div>
@endsection
