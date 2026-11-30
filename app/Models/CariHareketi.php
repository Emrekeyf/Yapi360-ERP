<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CariHareketi extends Model
{
    protected $table = 'cari_hareketleri';

    protected $fillable = [
        'cari_id',
        'fatura_id',
        'tahsilat_id',
        'tarih',
        'belge_tipi',
        'belge_id',
        'belge_no',
        'aciklama',
        'borc',
        'alacak',
        'para_birimi',
    ];

    protected function casts(): array
    {
        return [
            'tarih' => 'date',
            'borc' => 'decimal:2',
            'alacak' => 'decimal:2',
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

    public function tahsilat(): BelongsTo
    {
        return $this->belongsTo(Tahsilat::class);
    }
}
