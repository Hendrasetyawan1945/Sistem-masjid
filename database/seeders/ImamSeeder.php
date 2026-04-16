<?php

namespace Database\Seeders;

use App\Models\Imam;
use App\Models\Masjid;
use Illuminate\Database\Seeder;

class ImamSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::first();

        $imams = [
            [
                'nama' => 'Ustadz Muhammad Ridwan',
                'gelar' => 'Lc., M.A.',
                'spesialisasi' => 'Tafsir & Hadits',
                'no_telp' => '081234567891',
                'is_active' => true,
            ],
            [
                'nama' => 'Ustadz Abdul Rahman',
                'gelar' => 'S.Ag.',
                'spesialisasi' => 'Fiqih',
                'no_telp' => '081234567892',
                'is_active' => true,
            ],
            [
                'nama' => 'Ustadz Hasan Basri',
                'gelar' => 'Lc.',
                'spesialisasi' => 'Akhlak & Tasawuf',
                'no_telp' => '081234567893',
                'is_active' => true,
            ],
            [
                'nama' => 'Ustadz Yusuf Ibrahim',
                'gelar' => 'S.Pd.I.',
                'spesialisasi' => 'Sirah Nabawiyah',
                'no_telp' => '081234567894',
                'is_active' => true,
            ],
            [
                'nama' => 'Ustadz Ahmad Fauzi',
                'gelar' => 'M.Pd.I.',
                'spesialisasi' => 'Aqidah',
                'no_telp' => '081234567895',
                'is_active' => true,
            ],
        ];

        foreach ($imams as $imam) {
            Imam::create(array_merge($imam, ['id_masjid' => $masjid->id]));
        }
    }
}
