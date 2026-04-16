<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InfakSedekah extends Model
{
    protected $table = 'infak_sedekah';

    protected $fillable = [
        'id_masjid',
        'nama_donatur',
        'is_anonim',
        'jenis',
        'jumlah',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
        'tanggal' => 'date',
        'jumlah' => 'decimal:2',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }
}
