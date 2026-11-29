<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokHareketi extends Model
{
    protected $table = 'stok_hareketleri';

    protected $fillable = [
        'urun_id',
        'depo_id',
        'hedef_depo_id',
        'cari_id',
        'hareket_tipi',
        'miktar',
        'birim_fiyat',
        'islem_tarihi',
        'belge_no',
        'aciklama',
    ];

    protected $casts = [
        'miktar' => 'decimal:3',
        'birim_fiyat' => 'decimal:2',
        'islem_tarihi' => 'datetime',
    ];

    public function urun()
    {
        return $this->belongsTo(Urun::class, 'urun_id');
    }

    public function depo()
    {
        return $this->belongsTo(Depo::class, 'depo_id');
    }

    public function hedefDepo()
    {
        return $this->belongsTo(Depo::class, 'hedef_depo_id');
    }

    public function cari()
    {
        return $this->belongsTo(Cari::class, 'cari_id');
    }
}