<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'id_masjid',
        'id_user',
        'judul',
        'isi',
        'tanggal_tayang',
        'tanggal_berakhir',
        'is_published',
    ];

    protected $casts = [
        'tanggal_tayang' => 'date',
        'tanggal_berakhir' => 'date',
        'is_published' => 'boolean',
    ];

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class, 'id_masjid');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
