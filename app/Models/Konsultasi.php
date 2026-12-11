<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';

    protected $fillable = [
        'id_user',
        'nama_pengunjung',
        'alamat_pengunjung',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(KonsultasiDetail::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'detail_konsultasi', 'id_konsultasi', 'id_gejala')
            ->orderBy('kode_gejala');
    }

    public function hasilDiagnosis(): HasOne
    {
        return $this->hasOne(HasilDiagnosis::class, 'id_konsultasi', 'id_konsultasi');
    }

    public function getNamaPesertaAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }

        return $this->nama_pengunjung ?: 'Petani / Pengunjung';
    }
}
