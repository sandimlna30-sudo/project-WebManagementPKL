@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-plus text-blue-500 mr-2"></i> Tambah User Baru
        </h1>
        <p class="text-gray-600">Tambah akun untuk pembimbing atau guru PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('user-management.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Role <span class="text-red-500">*</span></label>
                <select name="role" id="role" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Pilih Role</option>
                    <option value="pembimbing">👨‍🏫 Pembimbing Industri</option>
                    <option value="guru">👩‍🏫 Guru Pembimbing</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">No Telepon</label>
                    <input type="text" name="no_telp" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Field untuk Guru -->
            <div id="guru-fields" class="hidden border-t pt-4 mt-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Guru</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">NIP</label>
                        <input type="text" name="nip" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Sekolah</label>
                        <input type="text" name="sekolah" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Bidang Studi</label>
                        <input type="text" name="bidang_studi" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Field untuk Pembimbing -->
            <div id="pembimbing-fields" class="hidden border-t pt-4 mt-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Pembimbing</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Jabatan</label>
                        <input type="text" name="jabatan" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Divisi</label>
                        <input type="text" name="divisi" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Perusahaan</label>
                        <input type="text" name="perusahaan" value="PT Akara Natura Nusantara" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('user-management.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const guruFields = document.getElementById('guru-fields');
    const pembimbingFields = document.getElementById('pembimbing-fields');

    roleSelect.addEventListener('change', function() {
        guruFields.classList.add('hidden');
        pembimbingFields.classList.add('hidden');
        
        if (this.value === 'guru') {
            guruFields.classList.remove('hidden');
        } else if (this.value === 'pembimbing') {
            pembimbingFields.classList.remove('hidden');
        }
    });
</script>
@endsection