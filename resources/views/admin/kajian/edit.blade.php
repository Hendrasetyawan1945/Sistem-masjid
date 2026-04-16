@extends('layouts.admin')

@section('title', 'Edit Kajian')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.kajian.update', $kajian) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Masjid *</label>
                    <select name="id_masjid" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('id_masjid') border-red-500 @enderror" required>
                        <option value="">Pilih Masjid</option>
                        @foreach($masjids as $masjid)
                        <option value="{{ $masjid->id }}" {{ old('id_masjid', $kajian->id_masjid) == $masjid->id ? 'selected' : '' }}>
                            {{ $masjid->nama_masjid }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_masjid')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Imam/Ustadz</label>
                    <select name="id_imam" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('id_imam') border-red-500 @enderror">
                        <option value="">Pilih Imam</option>
                        @foreach($imams as $imam)
                        <option value="{{ $imam->id }}" {{ old('id_imam', $kajian->id_imam) == $imam->id ? 'selected' : '' }}>
                            {{ $imam->nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_imam')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kajian *</label>
                <input type="text" name="nama_kajian" value="{{ old('nama_kajian', $kajian->nama_kajian) }}" placeholder="Contoh: Kajian Tafsir Al-Quran" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('nama_kajian') border-red-500 @enderror" required>
                @error('nama_kajian')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tema *</label>
                <input type="text" name="tema" value="{{ old('tema', $kajian->tema) }}" placeholder="Contoh: Tafsir Surah Al-Baqarah" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tema') border-red-500 @enderror" required>
                @error('tema')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $kajian->tanggal->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tanggal') border-red-500 @enderror" required>
                    @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Waktu Mulai *</label>
                    <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', $kajian->waktu_mulai) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('waktu_mulai') border-red-500 @enderror" required>
                    @error('waktu_mulai')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Waktu Selesai *</label>
                    <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', $kajian->waktu_selesai) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('waktu_selesai') border-red-500 @enderror" required>
                    @error('waktu_selesai')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Lokasi *</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $kajian->lokasi) }}" placeholder="Contoh: Ruang Utama Masjid" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('lokasi') border-red-500 @enderror" required>
                @error('lokasi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi kajian..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $kajian->deskripsi) }}</textarea>
                @error('deskripsi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Poster Kajian</label>
                @if($kajian->poster)
                <div class="mb-2">
                    <img src="{{ Storage::url($kajian->poster) }}" alt="{{ $kajian->nama_kajian }}" class="w-32 h-32 object-cover rounded-lg">
                </div>
                @endif
                <input type="file" name="poster" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('poster') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB (JPG, PNG). Kosongkan jika tidak ingin mengubah poster.</p>
                @error('poster')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status *</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('status') border-red-500 @enderror" required>
                    <option value="aktif" {{ old('status', $kajian->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ old('status', $kajian->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ old('status', $kajian->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
                @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.kajian.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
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