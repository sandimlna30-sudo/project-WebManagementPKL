@extends('layouts.admin')

@section('title', 'Dashboard Pembimbing')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Pembimbing</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::user()->nama }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <a href="{{ url('/absensi-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div class="text-3xl text-blue-500"><i class="fas fa-camera"></i></div>
        <div>
            <h3 class="font-semibold text-gray-800">Validasi Absensi</h3>
            <p class="text-gray-500 text-sm">Lihat dan validasi absensi siswa</p>
        </div>
    </a>
    <a href="{{ url('/jurnal-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div class="text-3xl text-green-500"><i class="fas fa-book"></i></div>
        <div>
            <h3 class="font-semibold text-gray-800">Verifikasi Jurnal</h3>
            <p class="text-gray-500 text-sm">Periksa dan verifikasi jurnal harian</p>
        </div>
    </a>
    <a href="{{ url('/tugas-pembimbing') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div class="text-3xl text-yellow-500"><i class="fas fa-tasks"></i></div>
        <div>
            <h3 class="font-semibold text-gray-800">Kelola Tugas</h3>
            <p class="text-gray-500 text-sm">Beri dan pantau tugas siswa</p>
        </div>
    </a>
    <a href="{{ url('/laporan') }}" class="bg-white rounded-xl shadow-md p-5 hover:shadow-lg transition flex items-center gap-4">
        <div class="text-3xl text-purple-500"><i class="fas fa-chart-line"></i></div>
        <div>
            <h3 class="font-semibold text-gray-800">Laporan Perkembangan</h3>
            <p class="text-gray-500 text-sm">Buat laporan perkembangan siswa</p>
        </div>
    </a>
</div>
@endsection