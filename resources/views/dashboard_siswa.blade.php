@extends('layouts.admin')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-2x1 font-bold text-gray-800">Dashboard Siswa</h1>
    <p class="text-gray-600">Selamat datang, {{ Auth::user()->nama }}!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <a href="{{ url('/absensi/create') }}" class="bg-white rounded-x1 shadow-md p-6 hover:shadow-lg transition text-center">
        <h3 class="font-semibold text-gray-800">Absensi Harian</h3>
        <p class="text-gray-500 text-sm mt-1">Lakukan absensi dengan selfie</p>
    </a>
    <a href="{{ url('/jurnal') }}" class="bg-white rounded-x1 shadow-md p-6 hover:shadow-lg transition text-center">
        <h3 class="font-semibold text-gray-800">Jurnal Harian</h3>
        <p class="text-gray-500 text-sm mt-1">Catat kegiatan harian PKL</p>
    </a>
    <a href="{{ url('/tugas-siswa') }}" class="bg-white rounded-x1 shadow-md p-6 hover:shadow-lg transition text-center">
        <h3 class="font-semibold text-gray-800">Tugas PKL</h3>
        <p class="text-gray-500 text-sm mt-1">Lihat dan laporkan tugas</p>
    </a>
    <a href="{{ url('/jadwal-siswa') }}" class="bg-white rounded-x1 shadow-md p-6 hover:shadow-lg transition text-center">
        <h3 class="font-semibold text-gray-800">Jadwal PKL</h3>
        <p class="text-gray-500 text-sm mt-1">Lihat jadwal kegiatan</p>
    </a>
</div>
@endsection