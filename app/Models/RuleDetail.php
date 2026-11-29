<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RuleDetail extends Model
{
    protected $table = 'detail_rule';
    protected $primaryKey = 'id_detail_rule';

    protected $fillable = [
        'id_rule',
        'id_gejala',
    ];

    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class, 'id_rule', 'id_rule');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }
}
