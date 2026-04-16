<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $fillable = [
        'id_masjid',
        'id_kajian',
        'judul',
        'foto',
        'keterangan',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }

    public function kajian(): BelongsTo
    {
        return $this->belongsTo(Kajian::class, 'id_kajian');
    }
}
