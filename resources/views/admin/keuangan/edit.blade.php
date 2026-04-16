@extends('layouts.admin')

@section('title', 'Edit Transaksi Keuangan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.keuangan.update', $keuangan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Masjid *</label>
                    <select name="id_masjid" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('id_masjid') border-red-500 @enderror" required>
                        <option value="">Pilih Masjid</option>
                        @foreach($masjids as $masjid)
                        <option value="{{ $masjid->id }}" {{ old('id_masjid', $keuangan->id_masjid) == $masjid->id ? 'selected' : '' }}>
                            {{ $masjid->nama_masjid }}
                        </option>
                        @endforeach
                    </select>
                    @error('id_masjid')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Transaksi *</label>
                    <select name="jenis" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('jenis') border-red-500 @enderror" required>
                        <option value="">Pilih Jenis</option>
                        <option value="pemasukan" {{ old('jenis', $keuangan->jenis) == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="pengeluaran" {{ old('jenis', $keuangan->jenis) == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
                <input type="text" name="kategori" value="{{ old('kategori', $keuangan->kategori) }}" placeholder="Contoh: Infak Jumat, Listrik, Renovasi" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('kategori') border-red-500 @enderror" required>
                @error('kategori')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Jumlah (Rp) *</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $keuangan->jumlah) }}" min="0" step="0.01" placeholder="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('jumlah') border-red-500 @enderror" required>
                    @error('jumlah')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $keuangan->tanggal->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('tanggal') border-red-500 @enderror" required>
                    @error('tanggal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Keterangan transaksi..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('keterangan') border-red-500 @enderror">{{ old('keterangan', $keuangan->keterangan) }}</textarea>
                @error('keterangan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Bukti Transaksi</label>
                @if($keuangan->bukti_foto)
                <div class="mb-2">
                    <img src="{{ Storage::url($keuangan->bukti_foto) }}" alt="Bukti Transaksi" class="w-32 h-32 object-cover rounded-lg">
                </div>
                @endif
                <input type="file" name="bukti_foto" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('bukti_foto') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Upload foto kwitansi/struk (Maksimal 2MB - JPG, PNG). Kosongkan jika tidak ingin mengubah.</p>
                @error('bukti_foto')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.keuangan.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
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