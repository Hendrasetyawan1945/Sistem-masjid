<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KhatibJumat extends Model
{
    protected $fillable = [
        'id_masjid',
        'id_imam',
        'tanggal',
        'tema_khutbah',
        'catatan',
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
}
