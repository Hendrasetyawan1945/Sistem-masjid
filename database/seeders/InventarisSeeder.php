<?php

namespace Database\Seeders;

use App\Models\Inventaris;
use App\Models\Masjid;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::first();

        $inventaris = [
            [
                'nama_barang' => 'Karpet Masjid Utama',
                'kategori' => 'Perlengkapan Sholat',
                'jumlah' => 50,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Ruang Utama Masjid',
                'tanggal_pengadaan' => '2023-01-15',
                'keterangan' => 'Karpet hijau untuk jamaah, kondisi masih sangat baik',
            ],
            [
                'nama_barang' => 'Sound System Masjid',
                'kategori' => 'Elektronik',
                'jumlah' => 1,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Ruang Utama Masjid',
                'tanggal_pengadaan' => '2022-06-10',
                'keterangan' => 'TOA ZA-2120, untuk pengeras suara sholat dan kajian',
            ],
            [
                'nama_barang' => 'Al-Quran Mushaf',
                'kategori' => 'Kitab & Buku',
                'jumlah' => 100,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Rak Buku Masjid',
                'tanggal_pengadaan' => '2023-03-20',
                'keterangan' => 'Al-Quran ukuran sedang untuk jamaah',
            ],
            [
                'nama_barang' => 'Kipas Angin Gantung',
                'kategori' => 'Elektronik',
                'jumlah' => 8,
                'kondisi' => 'rusak_ringan',
                'lokasi_penyimpanan' => 'Ruang Utama Masjid',
                'tanggal_pengadaan' => '2021-08-15',
                'keterangan' => '2 unit perlu perbaikan motor kipas',
            ],
            [
                'nama_barang' => 'Lemari Penyimpanan',
                'kategori' => 'Furniture',
                'jumlah' => 3,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Ruang Sekretariat',
                'tanggal_pengadaan' => '2022-11-05',
                'keterangan' => 'Lemari kayu untuk menyimpan dokumen dan perlengkapan',
            ],
            [
                'nama_barang' => 'Mukena Jamaah',
                'kategori' => 'Perlengkapan Sholat',
                'jumlah' => 25,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Lemari Mukena',
                'tanggal_pengadaan' => '2023-05-12',
                'keterangan' => 'Mukena putih untuk jamaah wanita',
            ],
            [
                'nama_barang' => 'Lampu LED Masjid',
                'kategori' => 'Elektronik',
                'jumlah' => 20,
                'kondisi' => 'rusak_berat',
                'lokasi_penyimpanan' => 'Gudang',
                'tanggal_pengadaan' => '2020-12-01',
                'keterangan' => '5 unit mati total, perlu diganti',
            ],
            [
                'nama_barang' => 'Sajadah Imam',
                'kategori' => 'Perlengkapan Sholat',
                'jumlah' => 2,
                'kondisi' => 'baik',
                'lokasi_penyimpanan' => 'Mihrab',
                'tanggal_pengadaan' => '2023-02-28',
                'keterangan' => 'Sajadah khusus imam, motif kaligrafi',
            ],
        ];

        foreach ($inventaris as $item) {
            Inventaris::create(array_merge($item, ['id_masjid' => $masjid->id]));
        }
    }
}