<?php

namespace Database\Seeders;

use App\Models\Masjid;
use App\Models\Pengurus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasjidSeeder extends Seeder
{
    public function run(): void
    {
        // Create Masjid
        $masjid = Masjid::create([
            'nama_masjid' => 'Masjid Al-Ikhlas',
            'alamat' => 'Jl. Raya Masjid No. 123',
            'kelurahan' => 'Kelurahan Sejahtera',
            'kecamatan' => 'Kecamatan Bahagia',
            'kota' => 'Jakarta Selatan',
            'kapasitas_jamaah' => 500,
            'tahun_berdiri' => 1995,
            'no_telp' => '021-12345678',
        ]);

        // Create Pengurus
        $pengurus = Pengurus::create([
            'id_masjid' => $masjid->id,
            'nama' => 'Ahmad Dahlan',
            'jabatan' => 'Ketua Takmir',
            'periode_mulai' => '2024-01-01',
            'periode_selesai' => '2026-12-31',
            'no_telp' => '081234567890',
        ]);

        // Create Admin User
        User::create([
            'name' => 'Admin Masjid',
            'email' => 'admin@masjid.com',
            'password' => Hash::make('password'),
            'id_pengurus' => $pengurus->id,
            'role' => 'admin',
        ]);

        // Create Bendahara User
        User::create([
            'name' => 'Bendahara Masjid',
            'email' => 'bendahara@masjid.com',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        // Create Sekretaris User
        User::create([
            'name' => 'Sekretaris Masjid',
            'email' => 'sekretaris@masjid.com',
            'password' => Hash::make('password'),
            'role' => 'sekretaris',
        ]);
    }
}
