<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiProbabilitas extends Model
{
    protected $table = 'nilai_probabilitas';
    protected $primaryKey = 'id_probabilitas';

    protected $fillable = [
        'id_gejala',
        'id_penyakit',
        'nilai_probabilitas',
    ];

    protected function casts(): array
    {
        return [
            'nilai_probabilitas' => 'float',
        ];
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }
}
