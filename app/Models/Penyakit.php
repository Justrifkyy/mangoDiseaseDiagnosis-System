<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penyakit extends Model
{
    protected $table = 'data_penyakit';
    protected $primaryKey = 'id_penyakit';

    protected $fillable = [
        'kode_penyakit',
        'nama_penyakit',
        'penyebab',
        'deskripsi',
        'nilai_prior',
    ];

    protected function casts(): array
    {
        return [
            'nilai_prior' => 'float',
        ];
    }

    public function solusi(): HasOne
    {
        return $this->hasOne(Solusi::class, 'id_penyakit', 'id_penyakit');
    }

    public function solusis(): HasMany
    {
        return $this->hasMany(Solusi::class, 'id_penyakit', 'id_penyakit');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class, 'id_penyakit', 'id_penyakit');
    }

    public function nilaiProbabilitas(): HasMany
    {
        return $this->hasMany(NilaiProbabilitas::class, 'id_penyakit', 'id_penyakit');
    }

    public function hasilDiagnoses(): HasMany
    {
        return $this->hasMany(HasilDiagnosis::class, 'id_penyakit', 'id_penyakit');
    }
}
