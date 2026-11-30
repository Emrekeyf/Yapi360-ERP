<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fatura extends Model
{
    protected $table = 'faturas';

    protected $fillable = [
        'irsaliye_id',
        'cari_id',
        'fatura_no',
        'fatura_tarihi',
        'vade_tarihi',
        'durum',
        'para_birimi',
        'ara_toplam',
        'iskonto_tutari',
        'kdv_tutari',
        'genel_toplam',
        'aciklama',
    ];

    protected function casts(): array
    {
        return [
            'fatura_tarihi' => 'date',
            'vade_tarihi' => 'date',
            'ara_toplam' => 'decimal:2',
            'iskonto_tutari' => 'decimal:2',
            'kdv_tutari' => 'decimal:2',
            'genel_toplam' => 'decimal:2',
        ];
    }

    public function irsaliye(): BelongsTo
    {
        return $this->belongsTo(Irsaliye::class);
    }

    public function cari(): BelongsTo
    {
        return $this->belongsTo(Cari::class);
    }

    public function kalemler(): HasMany
    {
        return $this->hasMany(FaturaKalemi::class);
    }

    public function tahsilatlar(): HasMany
    {
        return $this->hasMany(Tahsilat::class);
    }

    public function cariHareketleri(): HasMany
    {
        return $this->hasMany(CariHareketi::class);
    }
}
