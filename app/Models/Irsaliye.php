<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Irsaliye extends Model
{
    protected $fillable = [
        'siparis_id',
        'cari_id',
        'depo_id',
        'irsaliye_no',
        'irsaliye_tarihi',
        'durum',
        'aciklama',
    ];

    protected function casts(): array
    {
        return [
            'irsaliye_tarihi' => 'date',
        ];
    }

    public function siparis(): BelongsTo
    {
        return $this->belongsTo(Siparis::class);
    }

    public function cari(): BelongsTo
    {
        return $this->belongsTo(Cari::class);
    }

    public function depo(): BelongsTo
    {
        return $this->belongsTo(Depo::class);
    }

    public function kalemler(): HasMany
    {
        return $this->hasMany(IrsaliyeKalemi::class);
    }
}
