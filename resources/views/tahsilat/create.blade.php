@extends('erp')

@section('title', 'Yeni Tahsilat')

@section('content')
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
            <h2>Yeni Tahsilat</h2>
            <p>Müşteriden alınan ödeme veya çek kaydını oluşturun.</p>
        </div>
        <a href="{{ route('tahsilat.index') }}" class="btn gray">
            Tahsilat Listesine Dön
        </a>
    </div>
</div>

<div class="panel">
    <form method="POST" action="{{ route('tahsilat.store') }}">
        @csrf

        <div class="grid">
            <div>
                <label for="cari_id">Müşteri / Cari</label>
                <select id="cari_id" name="cari_id" required style="width:100%">
                    <option value="">Müşteri seçin</option>
                    @foreach($cariler as $cari)
                        <option
                            value="{{ $cari->id }}"
                            @selected(old('cari_id', $secilenFatura?->cari_id) == $cari->id)
                        >
                            {{ $cari->cari_kodu }} - {{ $cari->unvan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fatura_id">İlişkili Fatura</label>
                <select id="fatura_id" name="fatura_id" style="width:100%">
                    <option value="">Faturasız / Cari tahsilatı</option>
                    @foreach($faturalar as $fatura)
                        <option
                            value="{{ $fatura->id }}"
                            @selected(old('fatura_id', $secilenFatura?->id) == $fatura->id)
                        >
                            {{ $fatura->fatura_no }}
                            - {{ $fatura->cari->unvan ?? '-' }}
                            - {{ number_format((float) $fatura->genel_toplam, 2, ',', '.') }}
                            {{ $fatura->para_birimi }}
                        </option>
                    @endforeach
                </select>
                <p style="color:#64748b;font-size:12px">
                    Fatura seçerseniz müşteri ve para birimi eşleşmesi kontrol edilir.
                </p>
            </div>

            <div>
                <label for="tarih">Tahsilat Tarihi</label>
                <input
                    type="date"
                    id="tarih"
                    name="tarih"
                    value="{{ old('tarih', now()->format('Y-m-d')) }}"
                    required
                >
            </div>

            <div>
                <label for="tutar">Tahsilat Tutarı</label>
                <input
                    type="number"
                    id="tutar"
                    name="tutar"
                    min="0.01"
                    step="0.01"
                    value="{{ old('tutar') }}"
                    placeholder="Örn. 1000.00"
                    required
                >
            </div>

            <div>
                <label for="para_birimi">Para Birimi</label>
                <select id="para_birimi" name="para_birimi" required style="width:100%">
                    @foreach(['TRY', 'USD', 'EUR', 'GBP'] as $birim)
                        <option
                            value="{{ $birim }}"
                            @selected(old('para_birimi', $secilenFatura?->para_birimi ?? 'TRY') === $birim)
                        >
                            {{ $birim }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="yontem">Tahsilat Yöntemi</label>
                <select id="yontem" name="yontem" required style="width:100%">
                    <option value="nakit" @selected(old('yontem') === 'nakit')>Nakit</option>
                    <option value="havale" @selected(old('yontem') === 'havale')>Havale</option>
                    <option value="eft" @selected(old('yontem') === 'eft')>EFT</option>
                    <option value="kredi_karti" @selected(old('yontem') === 'kredi_karti')>Kredi Kartı</option>
                    <option value="cek" @selected(old('yontem') === 'cek')>Çek</option>
                </select>
            </div>
        </div>

        <div id="banka_alani" style="margin-top:16px">
            <label for="banka">Banka</label>
            <input
                type="text"
                id="banka"
                name="banka"
                value="{{ old('banka') }}"
                maxlength="150"
                placeholder="Banka adı"
            >
        </div>

        <div id="referans_alani" style="margin-top:16px">
            <label for="referans_no">Referans / İşlem No</label>
            <input
                type="text"
                id="referans_no"
                name="referans_no"
                value="{{ old('referans_no') }}"
                maxlength="150"
                placeholder="Banka veya POS işlem numarası"
            >
        </div>

        <div id="cek_alani" class="panel" style="margin-top:16px;display:none">
            <h3>Çek Bilgileri</h3>

            <div class="grid">
                <div>
                    <label for="cek_no">Çek Numarası</label>
                    <input
                        type="text"
                        id="cek_no"
                        name="cek_no"
                        value="{{ old('cek_no') }}"
                        maxlength="100"
                    >
                </div>

                <div>
                    <label for="cek_vade_tarihi">Çek Vade Tarihi</label>
                    <input
                        type="date"
                        id="cek_vade_tarihi"
                        name="cek_vade_tarihi"
                        value="{{ old('cek_vade_tarihi') }}"
                    >
                </div>
            </div>

            <p style="color:#92400e">
                Çek portföye kaydedilir. Tahsil edilene kadar cari borçtan düşülmez.
            </p>
        </div>

        <div style="margin-top:16px">
            <label for="aciklama">Açıklama</label>
            <textarea
                id="aciklama"
                name="aciklama"
                rows="3"
                style="width:100%"
                maxlength="5000"
            >{{ old('aciklama') }}</textarea>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:18px">
            <button type="submit" class="btn">
                Tahsilatı Kaydet
            </button>
            <a href="{{ route('tahsilat.index') }}" class="btn gray">
                Vazgeç
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const yontem = document.getElementById('yontem');
    const cekAlani = document.getElementById('cek_alani');
    const bankaAlani = document.getElementById('banka_alani');
    const referansAlani = document.getElementById('referans_alani');
    const cekNo = document.getElementById('cek_no');
    const cekVade = document.getElementById('cek_vade_tarihi');

    function alanlariGuncelle() {
        const cekSecildi = yontem.value === 'cek';

        cekAlani.style.display = cekSecildi ? 'block' : 'none';
        cekNo.required = cekSecildi;
        cekVade.required = cekSecildi;

        bankaAlani.style.display =
            ['havale', 'eft', 'cek'].includes(yontem.value) ? 'block' : 'none';

        referansAlani.style.display =
            ['havale', 'eft', 'kredi_karti'].includes(yontem.value) ? 'block' : 'none';
    }

    yontem.addEventListener('change', alanlariGuncelle);
    alanlariGuncelle();
});
</script>
@endsection
