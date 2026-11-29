<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilDiagnosis extends Model
{
    protected $table = 'hasil_diagnosis';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_konsultasi',
        'id_penyakit',
        'nilai_probabilitas',
        'skor_detail',
        'tersimpan_riwayat',
    ];

    protected function casts(): array
    {
        return [
            'nilai_probabilitas' => 'float',
            'skor_detail'        => 'array',
            'tersimpan_riwayat'  => 'boolean',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(Konsultasi::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }

    public function getPersentaseAttribute(): float
    {
        return round(((float) $this->nilai_probabilitas) * 100, 2);
    }
}
