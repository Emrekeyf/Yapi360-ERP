<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tahsilat extends Model
{
    protected $table = 'tahsilatlar';

    protected $fillable = [
        'cari_id',
        'fatura_id',
        'tahsilat_no',
        'tarih',
        'tutar',
        'para_birimi',
        'yontem',
        'banka',
        'referans_no',
        'durum',
        'aciklama',
    ];

    protected function casts(): array
    {
        return [
            'tarih' => 'date',
            'tutar' => 'decimal:2',
        ];
    }

    public function cari(): BelongsTo
    {
        return $this->belongsTo(Cari::class);
    }

    public function fatura(): BelongsTo
    {
        return $this->belongsTo(Fatura::class);
    }

    public function cek(): HasOne
    {
        return $this->hasOne(Cek::class);
    }

    public function cariHareketleri()
    {
        return $this->hasMany(CariHareketi::class);
    }
}
