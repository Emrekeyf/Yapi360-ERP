<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Urun extends Model
{
    protected $table = 'uruns';

    protected $fillable = [
        'stok_kodu',
        'urun_adi',
        'kategori',
        'birim',
        'birim_cevrim',
        'alis_fiyati',
        'satis_fiyati',
        'kdv_orani',
        'kritik_stok',
        'barkod',
        'tedarikci',
        'aktif',
    ];

    protected $casts = [
        'alis_fiyati' => 'decimal:2',
        'satis_fiyati' => 'decimal:2',
        'kdv_orani' => 'decimal:2',
        'kritik_stok' => 'decimal:3',
        'aktif' => 'boolean',
    ];

    public function stoklar()
    {
        return $this->hasMany(Stok::class, 'urun_id');
    }

    public function stokHareketleri()
    {
        return $this->hasMany(StokHareketi::class, 'urun_id');
    }

    public function depolar()
    {
        return $this->belongsToMany(
            Depo::class,
            'stoks',
            'urun_id',
            'depo_id'
        )->withPivot('miktar')->withTimestamps();
    }
}