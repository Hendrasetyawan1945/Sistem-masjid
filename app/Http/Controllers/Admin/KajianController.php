<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kajian;
use App\Models\Masjid;
use App\Models\Imam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KajianController extends Controller
{
    public function index()
    {
        $kajians = Kajian::with(['masjid', 'imam'])
            ->latest()
            ->paginate(10);
        
        return view('admin.kajian.index', compact('kajians'));
    }

    public function create()
    {
        $masjids = Masjid::all();
        $imams = Imam::where('is_active', true)->get();
        
        return view('admin.kajian.create', compact('masjids', 'imams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'id_imam' => 'nullable|exists:imams,id',
            'nama_kajian' => 'required|string|max:255',
            'tema' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'status' => 'required|in:aktif,selesai,batal',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('kajian', 'public');
        }

        Kajian::create($validated);

        return redirect()->route('admin.kajian.index')
            ->with('success', 'Kajian berhasil ditambahkan');
    }

    public function show(Kajian $kajian)
    {
        $kajian->load(['masjid', 'imam', 'galeris']);
        return view('admin.kajian.show', compact('kajian'));
    }

    public function edit(Kajian $kajian)
    {
        $masjids = Masjid::all();
        $imams = Imam::where('is_active', true)->get();
        
        return view('admin.kajian.edit', compact('kajian', 'masjids', 'imams'));
    }

    public function update(Request $request, Kajian $kajian)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'id_imam' => 'nullable|exists:imams,id',
            'nama_kajian' => 'required|string|max:255',
            'tema' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'status' => 'required|in:aktif,selesai,batal',
        ]);

        if ($request->hasFile('poster')) {
            if ($kajian->poster) {
                Storage::disk('public')->delete($kajian->poster);
            }
            $validated['poster'] = $request->file('poster')->store('kajian', 'public');
        }

        $kajian->update($validated);

        return redirect()->route('admin.kajian.index')
            ->with('success', 'Kajian berhasil diperbarui');
    }

    public function destroy(Kajian $kajian)
    {
        if ($kajian->poster) {
            Storage::disk('public')->delete($kajian->poster);
        }

        $kajian->delete();

        return redirect()->route('admin.kajian.index')
            ->with('success', 'Kajian berhasil dihapus');
    }
}