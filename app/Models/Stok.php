<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $table = 'stoks';

    protected $fillable = [
        'urun_id',
        'depo_id',
        'miktar',
    ];

    protected $casts = [
        'miktar' => 'decimal:3',
    ];

    public function urun()
    {
        return $this->belongsTo(Urun::class, 'urun_id');
    }

    public function depo()
    {
        return $this->belongsTo(Depo::class, 'depo_id');
    }
}