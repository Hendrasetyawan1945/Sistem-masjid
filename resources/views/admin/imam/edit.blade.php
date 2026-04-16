@extends('layouts.admin')

@section('title', 'Edit Imam')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.imam.update', $imam) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Masjid</label>
                <select name="id_masjid" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('id_masjid') border-red-500 @enderror" required>
                    <option value="">Pilih Masjid</option>
                    @foreach($masjids as $masjid)
                    <option value="{{ $masjid->id }}" {{ old('id_masjid', $imam->id_masjid) == $masjid->id ? 'selected' : '' }}>
                        {{ $masjid->nama_masjid }}
                    </option>
                    @endforeach
                </select>
                @error('id_masjid')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap *</label>
                <input type="text" name="nama" value="{{ old('nama', $imam->nama) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('nama') border-red-500 @enderror" required>
                @error('nama')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Gelar</label>
                <input type="text" name="gelar" value="{{ old('gelar', $imam->gelar) }}" placeholder="Contoh: Lc., M.A." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('gelar') border-red-500 @enderror">
                @error('gelar')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Spesialisasi</label>
                <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $imam->spesialisasi) }}" placeholder="Contoh: Tafsir & Hadits" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('spesialisasi') border-red-500 @enderror">
                @error('spesialisasi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">No. Telepon</label>
                <input type="text" name="no_telp" value="{{ old('no_telp', $imam->no_telp) }}" placeholder="08xxxxxxxxxx" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('no_telp') border-red-500 @enderror">
                @error('no_telp')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Foto</label>
                @if($imam->foto)
                <div class="mb-2">
                    <img src="{{ Storage::url($imam->foto) }}" alt="{{ $imam->nama }}" class="w-32 h-32 object-cover rounded-lg">
                </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('foto') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB (JPG, PNG). Kosongkan jika tidak ingin mengubah foto.</p>
                @error('foto')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $imam->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                </label>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.imam.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
