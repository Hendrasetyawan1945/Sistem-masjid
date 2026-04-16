<?php

namespace Database\Seeders;

use App\Models\Kajian;
use App\Models\Masjid;
use App\Models\Imam;
use Illuminate\Database\Seeder;

class KajianSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::first();
        $imams = Imam::all();

        $kajians = [
            [
                'nama_kajian' => 'Kajian Tafsir Al-Quran',
                'tema' => 'Tafsir Surah Al-Baqarah',
                'tanggal' => now()->addDays(7),
                'waktu_mulai' => '19:30:00',
                'waktu_selesai' => '21:00:00',
                'lokasi' => 'Ruang Utama Masjid',
                'deskripsi' => 'Kajian rutin tafsir Al-Quran setiap minggu',
                'status' => 'aktif',
            ],
            [
                'nama_kajian' => 'Kajian Fiqih Muamalah',
                'tema' => 'Hukum Jual Beli dalam Islam',
                'tanggal' => now()->addDays(14),
                'waktu_mulai' => '20:00:00',
                'waktu_selesai' => '21:30:00',
                'lokasi' => 'Aula Masjid',
                'deskripsi' => 'Membahas hukum-hukum muamalah dalam kehidupan sehari-hari',
                'status' => 'aktif',
            ],
            [
                'nama_kajian' => 'Kajian Akhlak',
                'tema' => 'Akhlak Kepada Orang Tua',
                'tanggal' => now()->addDays(21),
                'waktu_mulai' => '19:00:00',
                'waktu_selesai' => '20:30:00',
                'lokasi' => 'Ruang Utama Masjid',
                'deskripsi' => 'Kajian tentang pentingnya berbakti kepada orang tua',
                'status' => 'aktif',
            ],
        ];

        foreach ($kajians as $index => $kajian) {
            Kajian::create(array_merge($kajian, [
                'id_masjid' => $masjid->id,
                'id_imam' => $imams[$index % $imams->count()]->id,
            ]));
        }
    }
}
