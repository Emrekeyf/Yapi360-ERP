<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaturaKalemi extends Model
{
    protected $table = 'fatura_kalemis';

    protected $fillable = [
        'fatura_id',
        'irsaliye_kalemi_id',
        'urun_id',
        'miktar',
        'birim_fiyat',
        'iskonto_orani',
        'iskonto_tutari',
        'kdv_orani',
        'kdv_tutari',
        'satir_toplami',
    ];

    protected function casts(): array
    {
        return [
            'miktar' => 'decimal:3',
            'birim_fiyat' => 'decimal:2',
            'iskonto_orani' => 'decimal:2',
            'iskonto_tutari' => 'decimal:2',
            'kdv_orani' => 'decimal:2',
            'kdv_tutari' => 'decimal:2',
            'satir_toplami' => 'decimal:2',
        ];
    }

    public function fatura(): BelongsTo
    {
        return $this->belongsTo(Fatura::class);
    }

    public function irsaliyeKalemi(): BelongsTo
    {
        return $this->belongsTo(IrsaliyeKalemi::class);
    }

    public function urun(): BelongsTo
    {
        return $this->belongsTo(Urun::class);
    }
}
