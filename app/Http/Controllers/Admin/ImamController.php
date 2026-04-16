<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Imam;
use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImamController extends Controller
{
    public function index()
    {
        $imams = Imam::with('masjid')->latest()->paginate(10);
        return view('admin.imam.index', compact('imams'));
    }

    public function create()
    {
        $masjids = Masjid::all();
        return view('admin.imam.create', compact('masjids'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'spesialisasi' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('imam', 'public');
        }

        Imam::create($validated);

        return redirect()->route('admin.imam.index')
            ->with('success', 'Data imam berhasil ditambahkan');
    }

    public function show(Imam $imam)
    {
        $imam->load('masjid', 'jadwalImams', 'kajians');
        return view('admin.imam.show', compact('imam'));
    }

    public function edit(Imam $imam)
    {
        $masjids = Masjid::all();
        return view('admin.imam.edit', compact('imam', 'masjids'));
    }

    public function update(Request $request, Imam $imam)
    {
        $validated = $request->validate([
            'id_masjid' => 'required|exists:masjids,id',
            'nama' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:100',
            'spesialisasi' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($imam->foto) {
                Storage::disk('public')->delete($imam->foto);
            }
            $validated['foto'] = $request->file('foto')->store('imam', 'public');
        }

        $imam->update($validated);

        return redirect()->route('admin.imam.index')
            ->with('success', 'Data imam berhasil diperbarui');
    }

    public function destroy(Imam $imam)
    {
        if ($imam->foto) {
            Storage::disk('public')->delete($imam->foto);
        }

        $imam->delete();

        return redirect()->route('admin.imam.index')
            ->with('success', 'Data imam berhasil dihapus');
    }
}
