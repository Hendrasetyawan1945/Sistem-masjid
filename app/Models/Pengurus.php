<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengurus extends Model
{
    protected $table = 'pengurus';

    protected $fillable = [
        'id_masjid',
        'nama',
        'jabatan',
        'periode_mulai',
        'periode_selesai',
        'no_telp',
        'foto',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_pengurus');
    }
}
