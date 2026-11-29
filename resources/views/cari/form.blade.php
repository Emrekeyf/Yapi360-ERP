
@extends('erp')

@section('title',$cari->exists ? 'Cari Düzenle' : 'Yeni Cari')

@section('content')

<h1>{{ $cari->exists ? 'Cari Düzenle' : 'Yeni Cari Ekle' }}</h1>

<div class="panel">

<form method="POST" action="{{ $cari->exists ? route('cari.update',$cari) : route('cari.store') }}">

    @csrf

    @if($cari->exists)
        @method('PUT')
    @endif

    <h2>Genel Bilgiler</h2>

    <div class="grid">

        @foreach([
            'cari_kodu'=>['Cari Kodu',50,true],
            'unvan'=>['Firma Unvanı',255,true],
            'vergi_no'=>['Vergi / Kimlik No',11,false],
            'vergi_dairesi'=>['Vergi Dairesi',255,false],
            'telefon'=>['Telefon',30,false],
            'il'=>['İl',100,false],
            'ilce'=>['İlçe',100,false],
            'satisci'=>['Satış Temsilcisi',255,false]
        ] as $alan=>$bilgi)

            <div>
                <label>{{ $bilgi[0] }}</label>
                <input name="{{ $alan }}"
                       value="{{ old($alan,$cari->$alan) }}"
                       maxlength="{{ $bilgi[1] }}"
                       @if($bilgi[2]) required @endif>
            </div>

        @endforeach

        <div>
            <label>E-posta</label>
            <input type="email" name="email"
                   value="{{ old('email',$cari->email) }}" maxlength="255">
        </div>

        <div>
            <label>Cari Tipi</label>
            <select name="cari_tipi" required>
                @foreach(['musteri'=>'Müşteri','tedarikci'=>'Tedarikçi','her_ikisi'=>'Her İkisi'] as $kod=>$ad)
                    <option value="{{ $kod }}" @selected(old('cari_tipi',$cari->cari_tipi)===$kod)>{{ $ad }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Durum</label>
            <select name="aktif">
                <option value="1" @selected(old('aktif',(int)$cari->aktif)==1)>Aktif</option>
                <option value="0" @selected(old('aktif',(int)$cari->aktif)==0)>Pasif</option>
            </select>
        </div>

    </div>

    <br>

    <label>Adres</label>
    <textarea name="adres" rows="3" maxlength="10000">{{ old('adres',$cari->adres) }}</textarea>

    <h2>Finansal Başlangıç Bilgileri</h2>

    <div class="grid">

        <div>
            <label>Risk Limiti</label>
            <input type="number" name="risk_limiti" min="0" step="0.01"
                   value="{{ old('risk_limiti',$cari->risk_limiti) }}">
        </div>

        <div>
            <label>Limitsiz Risk</label>
            <select name="limitsiz_risk">
                <option value="0" @selected(old('limitsiz_risk',(int)$cari->limitsiz_risk)==0)>Hayır</option>
                <option value="1" @selected(old('limitsiz_risk',(int)$cari->limitsiz_risk)==1)>Evet</option>
            </select>
        </div>

        <div>
            <label>Açılış Bakiyesi</label>
            <input type="number" name="acilis_bakiyesi" min="0" step="0.01"
                   value="{{ old('acilis_bakiyesi',$cari->acilis_bakiyesi) }}">
        </div>

        <div>
            <label>Bakiye Yönü</label>
            <select name="bakiye_yonu">
                <option value="">Seçiniz</option>
                <option value="B" @selected(old('bakiye_yonu',$cari->bakiye_yonu)==='B')>Borç</option>
                <option value="A" @selected(old('bakiye_yonu',$cari->bakiye_yonu)==='A')>Alacak</option>
            </select>
        </div>

        <div>
            <label>Döviz Kodu</label>
            <input name="doviz" maxlength="3" pattern="[A-Z]{3}"
                   value="{{ old('doviz',$cari->doviz) }}"
                   placeholder="TRY, USD, EUR">
        </div>

        <div>
            <label>Açılış Bakiye Tarihi</label>
            <input type="date" name="acilis_bakiye_tarihi"
                   value="{{ old('acilis_bakiye_tarihi',$cari->acilis_bakiye_tarihi?->format('Y-m-d')) }}">
        </div>

    </div>

    <br>

    <label>Notlar</label>
    <textarea name="notlar" rows="4" maxlength="10000">{{ old('notlar',$cari->notlar) }}</textarea>

    <br><br>

    <a class="btn gray" href="{{ route('cari.index') }}">İptal</a>
    <button class="btn" type="submit">Kaydet</button>

</form>
</div>
@endsection
