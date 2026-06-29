@extends('layouts.admin')

@section('title', 'Edit Absensi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-edit text-yellow-500 mr-2"></i> Edit Data Absensi
        </h1>
        <p class="text-gray-600">Mengubah data absensi siswa</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('absensi.koordinator.update', $absensi->id_absensi) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                    <select name="id_siswa" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id_siswa }}" {{ $absensi->id_siswa == $s->id_siswa ? 'selected' : '' }}>
                                {{ $s->pengguna->nama }} ({{ $s->asal_sekolah ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ $absensi->tanggal }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Jam Masuk</label>
                    <input type="time" name="jam_masuk" value="{{ $absensi->jam_masuk }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Jam Pulang</label>
                    <input type="time" name="jam_pulang" value="{{ $absensi->jam_pulang }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status Absen <span class="text-red-500">*</span></label>
                    <select name="status_absen" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="hadir" {{ $absensi->status_absen == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ $absensi->status_absen == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ $absensi->status_absen == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpha" {{ $absensi->status_absen == 'alpha' ? 'selected' : '' }}>Alpha (Tanpa Keterangan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status Validasi <span class="text-red-500">*</span></label>
                    <select name="status_validasi" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="pending" {{ $absensi->status_validasi == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                        <option value="disetujui" {{ $absensi->status_validasi == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ $absensi->status_validasi == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('absensi.koordinator.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection