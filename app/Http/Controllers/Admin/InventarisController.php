<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::with('masjid')
            ->latest()
            ->paginate(10);
        
        // Summary by kondisi
        $summary = [
            'baik' => Inventaris::where('kondisi', 'baik')->count(),
            'rusak_ringan' => Inventaris::where('kondisi', 'rusak_ringan')->count(),
            'rusak_berat' => Inventaris::where('kondisi', 'rusak_berat')->count(),
            'total' => Inventaris::count(),
        ];
        
        return view('admin.inventaris.index', compact('inventaris', 'summary'));
    }

    public function create()
    {
        $masjids = Masjid::all();
        return view('admin.inventaris.create', compact('masjids'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi_penyimpanan' => 'nullable|string|max:255',
            'tanggal_pengadaan' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        Inventaris::create($validated);

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan');
    }

    public function show(Inventaris $inventari)
    {
        $inventari->load('masjid');
        return view('admin.inventaris.show', compact('inventari'));
    }

    public function edit(Inventaris $inventari)
    {
        $masjids = Masjid::all();
        return view('admin.inventaris.edit', compact('inventari', 'masjids'));
    }

    public function update(Request $request, Inventaris $inventari)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi_penyimpanan' => 'nullable|string|max:255',
            'tanggal_pengadaan' => 'nullable|date',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($inventari->foto) {
                Storage::disk('public')->delete($inventari->foto);
            }
            $validated['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        $inventari->update($validated);

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui');
    }

    public function destroy(Inventaris $inventari)
    {
        if ($inventari->foto) {
            Storage::disk('public')->delete($inventari->foto);
        }

        $inventari->delete();

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus');
    }
}