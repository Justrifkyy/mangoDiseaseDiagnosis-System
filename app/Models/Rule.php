<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rule extends Model
{
    protected $table = 'rule_base';
    protected $primaryKey = 'id_rule';

    protected $fillable = [
        'kode_rule',
        'id_penyakit',
    ];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }

    public function details(): HasMany
    {
        return $this->hasMany(RuleDetail::class, 'id_rule', 'id_rule');
    }

    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'detail_rule', 'id_rule', 'id_gejala')
            ->orderBy('kode_gejala');
    }
}
