<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cari extends Model
{
    protected $table = 'caris';

    protected $fillable = [
        'cari_kodu',
        'unvan',
        'cari_tipi',
        'vergi_no',
        'vergi_dairesi',
        'telefon',
        'email',
        'il',
        'ilce',
        'adres',
        'risk_limiti',
        'limitsiz_risk',
        'acilis_bakiyesi',
        'bakiye_yonu',
        'doviz',
        'acilis_bakiye_tarihi',
        'son_islem_tarihi',
        'satisci',
        'notlar',
        'aktif',
    ];

    protected $casts = [
        'risk_limiti' => 'decimal:2',
        'acilis_bakiyesi' => 'decimal:2',
        'limitsiz_risk' => 'boolean',
        'aktif' => 'boolean',
        'acilis_bakiye_tarihi' => 'date',
        'son_islem_tarihi' => 'date',
    ];

    public function stokHareketleri(): HasMany
    {
        return $this->hasMany(StokHareketi::class, 'cari_id');
    }

    public function faturalar(): HasMany
    {
        return $this->hasMany(Fatura::class, 'cari_id');
    }

    public function tahsilatlar(): HasMany
    {
        return $this->hasMany(Tahsilat::class, 'cari_id');
    }

    public function cariHareketleri(): HasMany
    {
        return $this->hasMany(CariHareketi::class, 'cari_id');
    }
}
