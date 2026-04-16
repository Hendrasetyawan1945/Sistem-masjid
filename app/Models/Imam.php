<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Imam extends Model
{
    protected $fillable = [
        'id_masjid',
        'nama',
        'gelar',
        'spesialisasi',
        'no_telp',
        'foto',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }

    public function jadwalImams(): HasMany
    {
        return $this->hasMany(JadwalImam::class, 'id_imam');
    }

    public function khatibJumats(): HasMany
    {
        return $this->hasMany(KhatibJumat::class, 'id_imam');
    }

    public function kajians(): HasMany
    {
        return $this->hasMany(Kajian::class, 'id_imam');
    }
}
