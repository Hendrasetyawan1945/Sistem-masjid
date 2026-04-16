<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventaris extends Model
{
    protected $fillable = [
        'id_masjid',
        'nama_barang',
        'kategori',
        'jumlah',
        'kondisi',
        'lokasi_penyimpanan',
        'tanggal_pengadaan',
        'keterangan',
        'foto',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }
}
