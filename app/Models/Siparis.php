<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siparis extends Model
{
    protected $table = 'siparis';

    protected $fillable = [
        'cari_id',
        'depo_id',
        'siparis_no',
        'siparis_tarihi',
        'teslim_tarihi',
        'durum',
        'aciklama',
        'ara_toplam',
        'iskonto_tutari',
        'kdv_tutari',
        'genel_toplam',
        'para_birimi',
    ];

    protected $casts = [
        'siparis_tarihi' => 'date',
        'teslim_tarihi' => 'date',
        'ara_toplam' => 'decimal:2',
        'iskonto_tutari' => 'decimal:2',
        'kdv_tutari' => 'decimal:2',
        'genel_toplam' => 'decimal:2',
    ];

    public function cari(): BelongsTo
    {
        return $this->belongsTo(Cari::class);
    }

    public function depo(): BelongsTo
    {
        return $this->belongsTo(Depo::class, 'depo_id');
    }

    public function kalemler(): HasMany
    {
        return $this->hasMany(SiparisKalemi::class, 'siparis_id');
    }
}
