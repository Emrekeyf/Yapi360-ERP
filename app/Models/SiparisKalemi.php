<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiparisKalemi extends Model
{
    protected $table = 'siparis_kalemis';

    protected $fillable = [
        'siparis_id',
        'urun_id',
        'miktar',
        'birim_fiyat',
        'iskonto_orani',
        'iskonto_tutari',
        'kdv_orani',
        'kdv_tutari',
        'satir_toplami',
    ];

    protected $casts = [
        'miktar' => 'decimal:3',
        'birim_fiyat' => 'decimal:2',
        'iskonto_orani' => 'decimal:2',
        'iskonto_tutari' => 'decimal:2',
        'kdv_orani' => 'decimal:2',
        'kdv_tutari' => 'decimal:2',
        'satir_toplami' => 'decimal:2',
    ];

    public function siparis(): BelongsTo
    {
        return $this->belongsTo(Siparis::class, 'siparis_id');
    }

    public function urun(): BelongsTo
    {
        return $this->belongsTo(Urun::class, 'urun_id');
    }
}
