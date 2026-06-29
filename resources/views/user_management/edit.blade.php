@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-edit text-yellow-500 mr-2"></i> Edit User
        </h1>
        <p class="text-gray-600">Ubah data akun pembimbing atau guru PKL</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('user-management.update', $user->id_pengguna) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Role</label>
                <input type="text" value="{{ $user->role == 'guru' ? 'Guru Pembimbing' : 'Pembimbing Industri' }}" 
                       class="w-full px-4 py-2 border rounded-lg bg-gray-100" readonly disabled>
                <input type="hidden" name="role" value="{{ $user->role }}">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-gray-400 text-xs mt-1">Kosongkan jika tidak ingin mengubah password</p>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">No Telepon</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Field untuk Guru -->
            @if($user->role == 'guru')
            <div class="border-t pt-4 mt-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Guru</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">NIP</label>
                        <input type="text" name="nip" value="{{ old('nip', $user->guru->nip ?? '') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Sekolah</label>
                        <input type="text" name="sekolah" value="{{ old('sekolah', $user->guru->sekolah ?? '') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Bidang Studi</label>
                        <input type="text" name="bidang_studi" value="{{ old('bidang_studi', $user->guru->bidang_studi ?? '') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            @endif

            <!-- Field untuk Pembimbing -->
            @if($user->role == 'pembimbing')
            <div class="border-t pt-4 mt-2">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Pembimbing</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $user->pembimbing->jabatan ?? '') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Divisi</label>
                        <input type="text" name="divisi" value="{{ old('divisi', $user->pembimbing->divisi ?? '') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Perusahaan</label>
                        <input type="text" name="perusahaan" value="{{ old('perusahaan', $user->pembimbing->perusahaan ?? 'PT Akara Natura Nusantara') }}" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            @endif

            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('user-management.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection