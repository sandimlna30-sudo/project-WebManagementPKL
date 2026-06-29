@extends('layouts.admin')

@section('title', 'Beri Tugas Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-tasks text-blue-500 mr-2"></i> Beri Tugas Baru
        </h1>
        <p class="text-gray-600">Memberikan tugas kepada siswa PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('tugas.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Pilih Siswa <span class="text-red-500">*</span>
                    </label>
                    <select name="id_siswa" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Siswa --</option>
                        <option value="all">SEMUA SISWA</option>
                        <option disabled>──────────────────</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id_siswa }}">{{ $s->pengguna->nama }}</option>
                        @endforeach
                    </select>
                    @error('id_siswa')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Judul Tugas <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul_tugas" value="{{ old('judul_tugas') }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Membuat Aplikasi Absensi" required>
                    @error('judul_tugas')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Deskripsi Tugas
                    </label>
                    <textarea name="deskripsi" rows="4" 
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Jelaskan detail tugas yang harus dikerjakan...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Tanggal Diberikan <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tgl_diberikan" value="{{ old('tgl_diberikan', date('Y-m-d')) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('tgl_diberikan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Deadline <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('deadline')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Status Tugas <span class="text-red-500">*</span>
                    </label>
                    <select name="status_tugas" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="pending" {{ old('status_tugas') == 'pending' ? 'selected' : '' }}>⏳ Pending (Belum Dikerjakan)</option>
                        <option value="proses" {{ old('status_tugas') == 'proses' ? 'selected' : '' }}>🔄 Proses (Sedang Dikerjakan)</option>
                        <option value="selesai" {{ old('status_tugas') == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    </select>
                    @error('status_tugas')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('tugas.pembimbing') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection