<?php

namespace Database\Seeders;

use App\Models\Pengumuman;
use App\Models\Masjid;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::first();
        $user = User::where('role', 'admin')->first();

        $pengumumans = [
            [
                'judul' => 'Jadwal Sholat Tarawih Ramadan 1445 H',
                'isi' => 'Assalamu\'alaikum warahmatullahi wabarakatuh. Dengan hormat, kami sampaikan jadwal sholat tarawih selama bulan Ramadan 1445 H akan dimulai pukul 20:00 WIB setiap malam. Diharapkan jamaah dapat hadir tepat waktu.',
                'tanggal_tayang' => now()->subDays(5),
                'tanggal_berakhir' => now()->addDays(25),
                'is_published' => true,
            ],
            [
                'judul' => 'Kajian Rutin Setiap Kamis Malam',
                'isi' => 'Bismillah. Kami mengundang seluruh jamaah untuk mengikuti kajian rutin setiap Kamis malam ba\'da Maghrib dengan tema "Akhlak Mulia dalam Kehidupan Sehari-hari". Kajian akan dipimpin oleh Ustadz Muhammad Ridwan, Lc., M.A.',
                'tanggal_tayang' => now()->subDays(3),
                'tanggal_berakhir' => null,
                'is_published' => true,
            ],
            [
                'judul' => 'Gotong Royong Bersih Masjid',
                'isi' => 'Assalamu\'alaikum. Dalam rangka menjaga kebersihan dan kenyamanan masjid, akan diadakan gotong royong bersih masjid pada hari Sabtu, 20 April 2026 pukul 07:00 WIB. Mari berpartisipasi untuk menjaga rumah Allah.',
                'tanggal_tayang' => now()->subDays(1),
                'tanggal_berakhir' => now()->addDays(10),
                'is_published' => true,
            ],
        ];

        foreach ($pengumumans as $pengumuman) {
            Pengumuman::create(array_merge($pengumuman, [
                'id_masjid' => $masjid->id,
                'id_user' => $user->id,
            ]));
        }
    }
}