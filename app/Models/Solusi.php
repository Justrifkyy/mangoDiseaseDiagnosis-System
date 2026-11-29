<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solusi extends Model
{
    protected $table = 'solusi';
    protected $primaryKey = 'id_solusi';

    protected $fillable = [
        'kode_solusi',
        'id_penyakit',
        'deskripsi_solusi',
    ];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }

    /**
     * Memecah deskripsi solusi menjadi array langkah-langkah (dipisah titik koma atau baris baru).
     */
    public function getLangkahListAttribute(): array
    {
        $parts = preg_split('/[;\r\n]+/', (string) $this->deskripsi_solusi);
        return array_values(array_filter(array_map('trim', $parts)));
    }
}
