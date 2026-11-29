
@extends('erp')

@section('title', $depo->exists ? 'Depo Düzenle' : 'Yeni Depo')

@section('content')

<h1>{{ $depo->exists ? 'Depo Düzenle' : 'Yeni Depo Ekle' }}</h1>

<div class="panel">

<form method="POST" action="{{ $depo->exists ? route('depo.update',$depo) : route('depo.store') }}">

    @csrf

    @if($depo->exists)
        @method('PUT')
    @endif

    <div class="grid">

        @foreach([
            'depo_kodu'=>['Depo Kodu',50,true],
            'depo_adi'=>['Depo Adı',255,true],
            'il'=>['İl',100,false],
            'ilce'=>['İlçe',100,false],
            'sorumlu'=>['Depo Sorumlusu',255,false],
            'telefon'=>['Telefon',30,false]
        ] as $alan=>$bilgi)

            <div>
                <label>{{ $bilgi[0] }}</label>
                <input name="{{ $alan }}"
                       value="{{ old($alan,$depo->$alan) }}"
                       maxlength="{{ $bilgi[1] }}"
                       @if($bilgi[2]) required @endif>
            </div>

        @endforeach

        <div>
            <label>Durum</label>
            <select name="aktif">
                <option value="1" @selected(old('aktif',(int)$depo->aktif)==1)>Aktif</option>
                <option value="0" @selected(old('aktif',(int)$depo->aktif)==0)>Pasif</option>
            </select>
        </div>

    </div>

    <br>

    <label>Adres</label>
    <textarea name="adres" rows="4" maxlength="10000">{{ old('adres',$depo->adres) }}</textarea>

    <p>Stoku bulunan depolar pasifleştirilemez.</p>

    <a class="btn gray" href="{{ route('depo.index') }}">İptal</a>
    <button class="btn" type="submit">Kaydet</button>

</form>
</div>
@endsection
