<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasMasjid;
use App\Models\InfakSedekah;
use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeuanganController extends Controller
{
    public function index()
    {
        $kasTransaksi = KasMasjid::with(['masjid', 'user'])
            ->latest('tanggal')
            ->paginate(15);
        
        // Summary
        $totalPemasukan = KasMasjid::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = KasMasjid::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldoKas = $totalPemasukan - $totalPengeluaran;
        
        // Bulan ini
        $bulanIni = now()->format('Y-m');
        $pemasukanBulanIni = KasMasjid::where('jenis', 'pemasukan')
            ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulanIni])
            ->sum('jumlah');
        $pengeluaranBulanIni = KasMasjid::where('jenis', 'pengeluaran')
            ->whereRaw("strftime('%Y-%m', tanggal) = ?", [$bulanIni])
            ->sum('jumlah');
        
        return view('admin.keuangan.index', compact(
            'kasTransaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni'
        ));
    }

    public function create()
    {
        $masjids = Masjid::all();
        return view('admin.keuangan.create', compact('masjids'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|max:2048',
        ]);

        $validated['id_user'] = auth()->id();

        if ($request->hasFile('bukti_foto')) {
            $validated['bukti_foto'] = $request->file('bukti_foto')->store('keuangan', 'public');
        }

        KasMasjid::create($validated);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil ditambahkan');
    }

    public function show(KasMasjid $keuangan)
    {
        $keuangan->load(['masjid', 'user']);
        return view('admin.keuangan.show', compact('keuangan'));
    }

    public function edit(KasMasjid $keuangan)
    {
        $masjids = Masjid::all();
        return view('admin.keuangan.edit', compact('keuangan', 'masjids'));
    }

    public function update(Request $request, KasMasjid $keuangan)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            if ($keuangan->bukti_foto) {
                Storage::disk('public')->delete($keuangan->bukti_foto);
            }
            $validated['bukti_foto'] = $request->file('bukti_foto')->store('keuangan', 'public');
        }

        $keuangan->update($validated);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil diperbarui');
    }

    public function destroy(KasMasjid $keuangan)
    {
        if ($keuangan->bukti_foto) {
            Storage::disk('public')->delete($keuangan->bukti_foto);
        }

        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus');
    }
}