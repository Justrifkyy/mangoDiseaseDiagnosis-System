<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $table = 'data_gejala';
    protected $primaryKey = 'id_gejala';

    protected $fillable = [
        'kode_gejala',
        'nama_gejala',
        'deskripsi',
    ];

    public function nilaiProbabilitas(): HasMany
    {
        return $this->hasMany(NilaiProbabilitas::class, 'id_gejala', 'id_gejala');
    }

    public function ruleDetails(): HasMany
    {
        return $this->hasMany(RuleDetail::class, 'id_gejala', 'id_gejala');
    }

    public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'detail_rule', 'id_gejala', 'id_rule');
    }

    public function konsultasiDetails(): HasMany
    {
        return $this->hasMany(KonsultasiDetail::class, 'id_gejala', 'id_gejala');
    }
}
