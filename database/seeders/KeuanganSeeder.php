<?php

namespace Database\Seeders;

use App\Models\KasMasjid;
use App\Models\Masjid;
use App\Models\User;
use Illuminate\Database\Seeder;

class KeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $masjid = Masjid::first();
        $user = User::where('role', 'admin')->first();

        $transaksi = [
            // Pemasukan
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Infak Jumat',
                'jumlah' => 2500000,
                'keterangan' => 'Infak Jumat minggu pertama April 2026',
                'tanggal' => '2026-04-04',
            ],
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Donasi Renovasi',
                'jumlah' => 5000000,
                'keterangan' => 'Donasi dari Bapak Ahmad untuk renovasi mihrab',
                'tanggal' => '2026-04-10',
            ],
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Infak Harian',
                'jumlah' => 750000,
                'keterangan' => 'Kotak infak harian minggu ini',
                'tanggal' => '2026-04-12',
            ],
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Zakat Fitrah',
                'jumlah' => 3200000,
                'keterangan' => 'Zakat fitrah dari jamaah',
                'tanggal' => '2026-04-08',
            ],
            
            // Pengeluaran
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Listrik',
                'jumlah' => 450000,
                'keterangan' => 'Tagihan listrik bulan Maret 2026',
                'tanggal' => '2026-04-05',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Air PDAM',
                'jumlah' => 125000,
                'keterangan' => 'Tagihan air PDAM bulan Maret 2026',
                'tanggal' => '2026-04-06',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Kebersihan',
                'jumlah' => 200000,
                'keterangan' => 'Pembelian sabun, deterjen, dan alat kebersihan',
                'tanggal' => '2026-04-08',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Perbaikan',
                'jumlah' => 350000,
                'keterangan' => 'Perbaikan kipas angin dan lampu masjid',
                'tanggal' => '2026-04-11',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Konsumsi Kajian',
                'jumlah' => 180000,
                'keterangan' => 'Snack untuk kajian rutin Kamis malam',
                'tanggal' => '2026-04-13',
            ],
            
            // Transaksi bulan lalu
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Infak Jumat',
                'jumlah' => 2200000,
                'keterangan' => 'Infak Jumat bulan Maret 2026',
                'tanggal' => '2026-03-29',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Listrik',
                'jumlah' => 420000,
                'keterangan' => 'Tagihan listrik bulan Februari 2026',
                'tanggal' => '2026-03-05',
            ],
        ];

        foreach ($transaksi as $item) {
            KasMasjid::create(array_merge($item, [
                'id_masjid' => $masjid->id,
                'id_user' => $user->id,
            ]));
        }
    }
}