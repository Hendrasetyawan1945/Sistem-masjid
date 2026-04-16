<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kajian extends Model
{
    protected $fillable = [
        'id_masjid',
        'id_imam',
        'nama_kajian',
        'tema',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'deskripsi',
        'poster',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }

    public function imam(): BelongsTo
    {
        return $this->belongsTo(Imam::class, 'id_imam');
    }

    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class, 'id_kajian');
    }
}
