@extends('layouts.admin')

@section('title', 'Tulis Jurnal')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tulis Jurnal Harian</h1>
        <p class="text-gray-600">Catat kegiatan dan hasil pekerjaan hari ini</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <form method="POST" action="{{ route('jurnal.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-calendar-alt text-blue-500 mr-1"></i> Tanggal
                </label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" readonly disabled>
                <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-tasks text-blue-500 mr-1"></i> Kegiatan Hari Ini <span class="text-red-500">*</span>
                </label>
                <textarea name="kegiatan" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Apa yang kamu kerjakan hari ini?" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-chart-line text-blue-500 mr-1"></i> Hasil / Output
                </label>
                <textarea name="hasil_kegiatan" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Apa hasil yang sudah dicapai?"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Jurnal
                </button>
                <a href="{{ route('jurnal.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection