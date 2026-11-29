
<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'numeric' => ':attribute sayısal bir değer olmalıdır.',
    'min' => [
        'numeric' => ':attribute en az :min olmalıdır.',
        'string' => ':attribute en az :min karakter olmalıdır.',
    ],
    'max' => [
        'numeric' => ':attribute en fazla :max olmalıdır.',
        'string' => ':attribute en fazla :max karakter olmalıdır.',
    ],
    'date' => ':attribute geçerli bir tarih olmalıdır.',
    'date_format' => ':attribute geçerli tarih biçiminde olmalıdır.',
    'after_or_equal' => ':attribute, :date tarihinden sonra veya aynı gün olmalıdır.',
    'exists' => 'Seçilen :attribute geçerli değil.',
    'different' => ':attribute ve :other birbirinden farklı olmalıdır.',
    'in' => 'Seçilen :attribute geçersiz.',
'custom' => [
    'bitis' => [
        'after_or_equal' => 'Bitiş tarihi, başlangıç tarihinden önce olamaz.',
    ],
    'hedef_depo_id' => [
        'different' => 'Kaynak depo ve hedef depo aynı olamaz.',
    ],
],

       'attributes' => [
        'urun_id' => 'Ürün',
        'depo_id' => 'Depo',
        'hedef_depo_id' => 'Hedef depo',
        'cari_id' => 'Cari',
        'miktar' => 'Miktar',
        'birim_fiyat' => 'Birim fiyat',
        'baslangic' => 'başlangıç tarihi',
        'bitis' => 'bitiş tarihi',
        'hareket_tipi' => 'İşlem türü',
    ],
];

