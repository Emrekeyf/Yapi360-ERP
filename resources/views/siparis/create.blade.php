@extends('erp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Yeni Satış Siparişi</h2>
            <p class="text-muted mb-0">Müşteri ve ürün bilgilerini girerek sipariş oluşturun.</p>
        </div>
        <a href="{{ route('siparis.index') }}" class="btn btn-outline-secondary">
            Sipariş Listesine Dön
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Kontrol edilmesi gereken alanlar var:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siparis.store') }}" method="POST" id="siparisForm">
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong>Sipariş Bilgileri</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">

<div class="col-md-6">
    <label class="form-label">Çıkış Deposu *</label>
    <select name="depo_id" class="form-select" required>
        <option value="">Depo seçin</option>
        @foreach($depolar as $depo)
            <option value="{{ $depo->id }}" @selected(old('depo_id') == $depo->id)>
                {{ $depo->depo_kodu }} - {{ $depo->depo_adi }}
            </option>
        @endforeach
    </select>
</div>

                        <label class="form-label">Müşteri *</label>
                        <select name="cari_id" class="form-select" required>
                            <option value="">Müşteri seçin</option>
                            @foreach($cariler as $cari)
                                <option value="{{ $cari->id }}" @selected(old('cari_id') == $cari->id)>
                                    {{ $cari->cari_kodu }} - {{ $cari->unvan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Sipariş Tarihi *</label>
                        <input type="date" name="siparis_tarihi"
                               class="form-control" value="{{ old('siparis_tarihi', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Teslim Tarihi</label>
                        <input type="date" name="teslim_tarihi"
                               class="form-control" value="{{ old('teslim_tarihi') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Para Birimi *</label>
                        <select name="para_birimi" class="form-select" required>
                            <option value="TRY" @selected(old('para_birimi', 'TRY') == 'TRY')>TRY - Türk Lirası</option>
                            <option value="USD" @selected(old('para_birimi') == 'USD')>USD - Amerikan Doları</option>
                            <option value="EUR" @selected(old('para_birimi') == 'EUR')>EUR - Euro</option>
                        </select>
                    </div>

                    <div class="col-md-9">
                        <label class="form-label">Açıklama</label>
                        <input type="text" name="aciklama" class="form-control"
                               value="{{ old('aciklama') }}" placeholder="Sipariş hakkında not...">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Sipariş Ürünleri</strong>
                <button type="button" class="btn btn-sm btn-outline-primary" id="urunEkle">
                    + Ürün Ekle
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle" id="urunTablosu">
                        <thead>
                            <tr>
                                <th style="min-width:240px">Ürün</th>
                                <th style="min-width:110px">Miktar</th>
                                <th style="min-width:140px">Birim Fiyat</th>
                                <th style="min-width:110px">İskonto %</th>
                                <th style="min-width:130px">Satır Toplamı</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="urunSatirlari">
                            <tr class="urun-satiri">
                                <td>
                                    <select name="urun_id[]" class="form-select urun-sec" required>
                                        <option value="">Ürün seçin</option>
                                        @foreach($urunler as $urun)
                                            <option value="{{ $urun->id }}"
                                                data-fiyat="{{ $urun->satis_fiyati ?? 0 }}"
                                                data-kdv="{{ $urun->kdv_orani }}">
                                                {{ $urun->stok_kodu }} - {{ $urun->urun_adi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="miktar[]" class="form-control miktar"
                                           min="0.001" step="0.001" value="1" required>
                                </td>
                                <td>
                                    <input type="number" name="birim_fiyat[]" class="form-control fiyat"
                                           min="0" step="0.01" value="0" required>
                                </td>
                                <td>
                                    <input type="number" name="iskonto_orani[]" class="form-control iskonto"
                                           min="0" max="100" step="0.01" value="0">
                                </td>
                                <td class="satir-toplam fw-semibold">0,00</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-danger satir-sil">Sil</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end mt-4">
                    <div class="col-md-5 col-lg-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ara Toplam</span>
                            <strong id="araToplam">0,00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>İskonto</span>
                            <strong id="iskontoToplam">0,00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>KDV</span>
                            <strong id="kdvToplam">0,00</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5">
                            <strong>Genel Toplam</strong>
                            <strong id="genelToplam">0,00</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('siparis.index') }}" class="btn btn-light">Vazgeç</a>
            <button type="submit" class="btn btn-primary px-4">Siparişi Kaydet</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const satirlar = document.getElementById('urunSatirlari');
    const urunEkle = document.getElementById('urunEkle');

    function formatTutar(tutar) {
        return tutar.toLocaleString('tr-TR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function hesapla() {
        let araToplam = 0;
        let iskontoToplam = 0;
        let kdvToplam = 0;

        satirlar.querySelectorAll('.urun-satiri').forEach(function (satir) {
            const miktar = parseFloat(satir.querySelector('.miktar').value) || 0;
            const fiyat = parseFloat(satir.querySelector('.fiyat').value) || 0;
            const iskontoOrani = parseFloat(satir.querySelector('.iskonto').value) || 0;
            const secim = satir.querySelector('.urun-sec');
            const secili = secim.options[secim.selectedIndex];
            const kdvOrani = parseFloat(secili?.dataset.kdv) || 0;

            const brut = miktar * fiyat;
            const iskonto = brut * iskontoOrani / 100;
            const net = brut - iskonto;
            const kdv = net * kdvOrani / 100;

            araToplam += brut;
            iskontoToplam += iskonto;
            kdvToplam += kdv;

            satir.querySelector('.satir-toplam').textContent = formatTutar(net + kdv);
        });

        document.getElementById('araToplam').textContent = formatTutar(araToplam);
        document.getElementById('iskontoToplam').textContent = formatTutar(iskontoToplam);
        document.getElementById('kdvToplam').textContent = formatTutar(kdvToplam);
        document.getElementById('genelToplam').textContent =
            formatTutar(araToplam - iskontoToplam + kdvToplam);
    }

    function olaylariBagla(satir) {
        satir.querySelectorAll('input, select').forEach(function (alan) {
            alan.addEventListener('input', hesapla);
            alan.addEventListener('change', function () {
                if (alan.classList.contains('urun-sec')) {
                    const secim = alan.options[alan.selectedIndex];
                    satir.querySelector('.fiyat').value = secim?.dataset.fiyat || 0;
                }
                hesapla();
            });
        });

        satir.querySelector('.satir-sil').addEventListener('click', function () {
            if (satirlar.querySelectorAll('.urun-satiri').length > 1) {
                satir.remove();
                hesapla();
            }
        });
    }

    urunEkle.addEventListener('click', function () {
        const ilkSatir = satirlar.querySelector('.urun-satiri');
        const yeniSatir = ilkSatir.cloneNode(true);

        yeniSatir.querySelector('.urun-sec').selectedIndex = 0;
        yeniSatir.querySelector('.miktar').value = 1;
        yeniSatir.querySelector('.fiyat').value = 0;
        yeniSatir.querySelector('.iskonto').value = 0;
        yeniSatir.querySelector('.satir-toplam').textContent = '0,00';

        satirlar.appendChild(yeniSatir);
        olaylariBagla(yeniSatir);
        hesapla();
    });

    satirlar.querySelectorAll('.urun-satiri').forEach(olaylariBagla);
    hesapla();
});
</script>
@endsection
