<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masjid extends Model
{
    protected $fillable = [
        'nama_masjid',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota',
        'kapasitas_jamaah',
        'tahun_berdiri',
        'no_telp',
        'foto',
    ];

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class, 'id_masjid');
    }

    public function imams(): HasMany
    {
        return $this->hasMany(Imam::class, 'id_masjid');
    }

    public function jadwalSholats(): HasMany
    {
        return $this->hasMany(JadwalSholat::class, 'id_masjid');
    }

    public function kajians(): HasMany
    {
        return $this->hasMany(Kajian::class, 'id_masjid');
    }

    public function kasMasjids(): HasMany
    {
        return $this->hasMany(KasMasjid::class, 'id_masjid');
    }

    public function infakSedekahs(): HasMany
    {
        return $this->hasMany(InfakSedekah::class, 'id_masjid');
    }

    public function inventaris(): HasMany
    {
        return $this->hasMany(Inventaris::class, 'id_masjid');
    }

    public function programKerjas(): HasMany
    {
        return $this->hasMany(ProgramKerja::class, 'id_masjid');
    }

    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'id_masjid');
    }

    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class, 'id_masjid');
    }
}
