@extends('layouts.admin')

@section('title', 'Buat Laporan Perkembangan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-plus-circle text-blue-500 mr-2"></i> Buat Laporan Perkembangan
        </h1>
        <p class="text-gray-600">Buat laporan perkembangan siswa PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('laporan.store') }}">
            @csrf

            <!-- Pilih Siswa -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user text-blue-500 mr-1"></i> Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="id_siswa" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id_siswa }}" {{ old('id_siswa') == $s->id_siswa ? 'selected' : '' }}>
                            {{ $s->pengguna->nama }} ({{ $s->asal_sekolah ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('id_siswa')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Periode Laporan -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-calendar-alt text-blue-500 mr-1"></i> Periode Laporan <span class="text-red-500">*</span>
                </label>
                <select name="periode_laporan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">-- Pilih Periode --</option>
                    <option value="Minggu 1" {{ old('periode_laporan') == 'Minggu 1' ? 'selected' : '' }}>Minggu 1</option>
                    <option value="Minggu 2" {{ old('periode_laporan') == 'Minggu 2' ? 'selected' : '' }}>Minggu 2</option>
                    <option value="Minggu 3" {{ old('periode_laporan') == 'Minggu 3' ? 'selected' : '' }}>Minggu 3</option>
                    <option value="Minggu 4" {{ old('periode_laporan') == 'Minggu 4' ? 'selected' : '' }}>Minggu 4</option>
                    <option value="Bulan 1" {{ old('periode_laporan') == 'Bulan 1' ? 'selected' : '' }}>Bulan 1</option>
                    <option value="Bulan 2" {{ old('periode_laporan') == 'Bulan 2' ? 'selected' : '' }}>Bulan 2</option>
                    <option value="Akhir PKL" {{ old('periode_laporan') == 'Akhir PKL' ? 'selected' : '' }}>Akhir PKL</option>
                </select>
                @error('periode_laporan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ringkasan Kegiatan -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-file-alt text-blue-500 mr-1"></i> Ringkasan Kegiatan <span class="text-red-500">*</span>
                </label>
                <textarea name="ringkasan_kegiatan" rows="5" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Deskripsikan kegiatan yang telah dilakukan siswa selama periode ini...">{{ old('ringkasan_kegiatan') }}</textarea>
                @error('ringkasan_kegiatan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nilai Kinerja -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-star text-blue-500 mr-1"></i> Nilai Kinerja (0-100)
                </label>
                <div class="flex items-center gap-3">
                    <input type="number" name="nilai_kinerja" value="{{ old('nilai_kinerja') }}" 
                           class="w-32 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           min="0" max="100" placeholder="0-100">
                    <span class="text-sm text-gray-400">(Opsional)</span>
                </div>
                @error('nilai_kinerja')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan Pembimbing -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note text-blue-500 mr-1"></i> Catatan Pembimbing
                </label>
                <textarea name="catatan_pembimbing" rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Catatan atau evaluasi dari pembimbing...">{{ old('catatan_pembimbing') }}</textarea>
                @error('catatan_pembimbing')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Laporan
                </button>
                <a href="{{ route('laporan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection