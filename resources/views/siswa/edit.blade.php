@extends('layouts.admin')

@section('title', 'Edit Siswa PKL')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-edit text-yellow-500 mr-2"></i> Edit Data Siswa
        </h1>
        <p class="text-gray-600">Ubah data siswa yang sedang melaksanakan PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('siswa.update', $siswa->id_siswa) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Informasi Akun -->
            <div class="border-b border-gray-200 pb-4 mb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    <i class="fas fa-user-circle text-blue-500 mr-2"></i> Informasi Akun
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama" value="{{ old('nama', $siswa->pengguna->nama) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror"
                               required>
                        @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $siswa->pengguna->email) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                               required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username" value="{{ old('username', $siswa->pengguna->username) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('username') border-red-500 @enderror"
                               required>
                        @error('username')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Password
                        </label>
                        <input type="password" name="password" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-gray-400 text-xs mt-1">Kosongkan jika tidak ingin mengubah password</p>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informasi Siswa -->
            <div class="border-b border-gray-200 pb-4 mb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    <i class="fas fa-graduation-cap text-green-500 mr-2"></i> Informasi Siswa
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            NISN
                        </label>
                        <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('nisn')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Asal Sekolah
                        </label>
                        <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $siswa->asal_sekolah) }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="SMK Negeri 1 Tasikmalaya">
                        @error('asal_sekolah')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Jurusan
                        </label>
                        <select name="jurusan" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" {{ old('jurusan', $siswa->jurusan) == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak (RPL)</option>
                            <option value="Teknik Komputer Jaringan" {{ old('jurusan', $siswa->jurusan) == 'Teknik Komputer Jaringan' ? 'selected' : '' }}>Teknik Komputer Jaringan (TKJ)</option>
                            <option value="Multimedia" {{ old('jurusan', $siswa->jurusan) == 'Multimedia' ? 'selected' : '' }}>Multimedia (MM)</option>
                            <option value="Teknik Kendaraan Ringan" {{ old('jurusan', $siswa->jurusan) == 'Teknik Kendaraan Ringan' ? 'selected' : '' }}>Teknik Kendaraan Ringan (TKR)</option>
                            <option value="Akuntansi" {{ old('jurusan', $siswa->jurusan) == 'Akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                        </select>
                        @error('jurusan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Kelas
                        </label>
                        <select name="kelas" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kelas</option>
                            <option value="10 RPL 1" {{ old('kelas', $siswa->kelas) == '10 RPL 1' ? 'selected' : '' }}>10 RPL 1</option>
                            <option value="10 RPL 2" {{ old('kelas', $siswa->kelas) == '10 RPL 2' ? 'selected' : '' }}>10 RPL 2</option>
                            <option value="11 RPL 1" {{ old('kelas', $siswa->kelas) == '11 RPL 1' ? 'selected' : '' }}>11 RPL 1</option>
                            <option value="11 RPL 2" {{ old('kelas', $siswa->kelas) == '11 RPL 2' ? 'selected' : '' }}>11 RPL 2</option>
                            <option value="12 RPL 1" {{ old('kelas', $siswa->kelas) == '12 RPL 1' ? 'selected' : '' }}>12 RPL 1</option>
                            <option value="12 RPL 2" {{ old('kelas', $siswa->kelas) == '12 RPL 2' ? 'selected' : '' }}>12 RPL 2</option>
                        </select>
                        @error('kelas')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Status PKL
                        </label>
                        <select name="status_pkl" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="aktif" {{ old('status_pkl', $siswa->status_pkl) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status_pkl', $siswa->status_pkl) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status_pkl', $siswa->status_pkl) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        @error('status_pkl')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex gap-3">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('siswa.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection