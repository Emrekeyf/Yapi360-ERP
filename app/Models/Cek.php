<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cek extends Model
{
    protected $table = 'cekler';

    protected $fillable = [
        'tahsilat_id',
        'cek_no',
        'banka',
        'vade_tarihi',
        'tutar',
        'durum',
    ];

    protected function casts(): array
    {
        return [
            'vade_tarihi' => 'date',
            'tutar' => 'decimal:2',
        ];
    }

    public function tahsilat(): BelongsTo
    {
        return $this->belongsTo(Tahsilat::class);
    }
}
