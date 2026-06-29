@extends('layouts.admin')

@section('title', 'Edit Administrasi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-edit text-yellow-500 mr-2"></i> Edit Data Administrasi
        </h1>
        <p class="text-gray-600">Ubah data pembayaran dan administrasi PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('administrasi.update', $administrasi->id_administrasi) }}">
            @csrf
            @method('PUT')

            <!-- Nama Pembayar -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user text-blue-500 mr-1"></i> Nama Pembayar <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_pembayar" value="{{ old('nama_pembayar', $administrasi->nama_pembayar) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Masukkan nama pembayar" required>
                @error('nama_pembayar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Administrasi -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tag text-blue-500 mr-1"></i> Jenis Administrasi <span class="text-red-500">*</span>
                </label>
                <select name="jenis_administrasi" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="">Pilih Jenis Administrasi</option>
                    <option value="Biaya PKL" {{ old('jenis_administrasi', $administrasi->jenis_administrasi) == 'Biaya PKL' ? 'selected' : '' }}>Biaya PKL</option>
                    <option value="Sertifikat" {{ old('jenis_administrasi', $administrasi->jenis_administrasi) == 'Sertifikat' ? 'selected' : '' }}>Sertifikat</option>
                    <option value="Dokumentasi" {{ old('jenis_administrasi', $administrasi->jenis_administrasi) == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                    <option value="Seragam" {{ old('jenis_administrasi', $administrasi->jenis_administrasi) == 'Seragam' ? 'selected' : '' }}>Seragam</option>
                    <option value="Lainnya" {{ old('jenis_administrasi', $administrasi->jenis_administrasi) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('jenis_administrasi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-calendar-alt text-blue-500 mr-1"></i> Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $administrasi->tanggal) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                @error('tanggal')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Total Biaya -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-money-bill-wave text-blue-500 mr-1"></i> Total Biaya (Rp) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                    <input type="number" name="total_biaya" value="{{ old('total_biaya', $administrasi->total_biaya) }}" 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0" step="1000" min="0" required>
                </div>
                @error('total_biaya')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Pembayaran -->
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-credit-card text-blue-500 mr-1"></i> Status Pembayaran <span class="text-red-500">*</span>
                </label>
                <select name="status_pembayaran" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                    <option value="belum" {{ old('status_pembayaran', $administrasi->status_pembayaran) == 'belum' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="sebagian" {{ old('status_pembayaran', $administrasi->status_pembayaran) == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                    <option value="lunas" {{ old('status_pembayaran', $administrasi->status_pembayaran) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
                @error('status_pembayaran')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-sticky-note text-blue-500 mr-1"></i> Keterangan (Opsional)
                </label>
                <textarea name="keterangan" rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Catatan tambahan...">{{ old('keterangan', $administrasi->keterangan) }}</textarea>
                @error('keterangan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-3">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('administrasi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection