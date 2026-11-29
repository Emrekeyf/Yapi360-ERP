<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depo extends Model
{
    protected $table = 'depos';

    protected $fillable = [
        'depo_kodu',
        'depo_adi',
        'adres',
        'il',
        'ilce',
        'sorumlu',
        'telefon',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function stoklar()
    {
        return $this->hasMany(Stok::class, 'depo_id');
    }

    public function urunler()
    {
        return $this->belongsToMany(
            Urun::class,
            'stoks',
            'depo_id',
            'urun_id'
        )->withPivot('miktar')->withTimestamps();
    }

    public function stokHareketleri()
    {
        return $this->hasMany(StokHareketi::class, 'depo_id');
    }

    public function gelenTransferler()
    {
        return $this->hasMany(StokHareketi::class, 'hedef_depo_id');
    }
}