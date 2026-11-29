<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsultasiDetail extends Model
{
    protected $table = 'detail_konsultasi';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_konsultasi',
        'id_gejala',
    ];

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }
}
