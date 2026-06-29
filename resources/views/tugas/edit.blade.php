@extends('layouts.admin')

@section('title', 'Edit Tugas')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-edit text-yellow-500 mr-2"></i> Edit Tugas
        </h1>
        <p class="text-gray-600">Mengubah data tugas yang sudah diberikan</p>
        <p class="text-sm text-gray-500 mt-1">
            <i class="fas fa-info-circle"></i> Catatan: Tugas yang diberikan ke "Semua Siswa" akan mengupdate semua siswa.
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('tugas.update', $tugas->id_tugas) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                    <select name="id_siswa" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Siswa --</option>
                        <option value="all" {{ old('id_siswa', $tugas->id_siswa) == 'all' ? 'selected' : '' }}>SEMUA SISWA</option>
                        <option disabled>──────────────────</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id_siswa }}" {{ old('id_siswa', $tugas->id_siswa) == $s->id_siswa ? 'selected' : '' }}>
                                {{ $s->pengguna->nama }} ({{ $s->asal_sekolah ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_siswa')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">
                        * Jika memilih "Semua Siswa", perubahan akan diterapkan ke semua siswa
                    </p>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Judul Tugas <span class="text-red-500">*</span></label>
                    <input type="text" name="judul_tugas" value="{{ old('judul_tugas', $tugas->judul_tugas) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Deskripsi Tugas</label>
                    <textarea name="deskripsi" rows="4" 
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Tanggal Diberikan</label>
                        <input type="date" name="tgl_diberikan" value="{{ old('tgl_diberikan', $tugas->tgl_diberikan) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Deadline</label>
                        <input type="date" name="deadline" value="{{ old('deadline', $tugas->deadline) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status Tugas</label>
                    <select name="status_tugas" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="pending" {{ $tugas->status_tugas == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="proses" {{ $tugas->status_tugas == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ $tugas->status_tugas == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('tugas.pembimbing') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection