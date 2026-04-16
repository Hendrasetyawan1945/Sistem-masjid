<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasMasjid;
use App\Models\Kajian;
use App\Models\Masjid;
use App\Models\InfakSedekah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $masjid = Masjid::first();
        
        // Total kas bulan ini
        $bulanIni = now()->format('Y-m');
        $pemasukan = KasMasjid::where('jenis', 'pemasukan')
            ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulanIni])
            ->sum('jumlah');
            
        $pengeluaran = KasMasjid::where('jenis', 'pengeluaran')
            ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulanIni])
            ->sum('jumlah');
        
        // Saldo kas real-time
        $totalPemasukan = KasMasjid::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = KasMasjid::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;
        
        // Kajian aktif & upcoming
        $kajianAktif = Kajian::where('status', 'aktif')
            ->where('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->take(5)
            ->get();
        
        // Pengumuman terbaru
        $pengumumanTerbaru = $masjid->pengumumans()
            ->where('is_published', true)
            ->where('tanggal_tayang', '<=', now())
            ->where(function($q) {
                $q->whereNull('tanggal_berakhir')
                  ->orWhere('tanggal_berakhir', '>=', now());
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
        
        // Data grafik 6 bulan terakhir
        $grafikData = $this->getGrafikKeuangan();
        
        return view('admin.dashboard', compact(
            'masjid',
            'pemasukan',
            'pengeluaran',
            'saldoKas',
            'kajianAktif',
            'pengumumanTerbaru',
            'grafikData'
        ));
    }
    
    private function getGrafikKeuangan()
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i)->format('Y-m');
            $bulanLabel = now()->subMonths($i)->format('M Y');
            
            $pemasukan = KasMasjid::where('jenis', 'pemasukan')
                ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
                ->sum('jumlah');
                
            $pengeluaran = KasMasjid::where('jenis', 'pengeluaran')
                ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulan])
                ->sum('jumlah');
            
            $data[] = [
                'bulan' => $bulanLabel,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
            ];
        }
        
        return $data;
    }
}
