@extends('layouts.admin')

@section('title', 'Detail Laporan Perkembangan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-file-alt text-blue-500 mr-2"></i> Detail Laporan Perkembangan
            </h1>
            <p class="text-gray-600">Lihat detail laporan perkembangan siswa PKL</p>
        </div>
        <div>
            @if(Auth::user()->role == 'guru')
                <a href="{{ route('laporan.guru') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('laporan.edit', $laporan->id_laporan) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('laporan.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Header Info -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Siswa</p>
                    <p class="font-semibold text-gray-800">{{ $laporan->siswa->pengguna->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Periode</p>
                    <p class="font-semibold text-gray-800">{{ $laporan->periode_laporan }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase">Tanggal Laporan</p>
                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($laporan->tgl_laporan)->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="px-6 py-5 space-y-5">
            <!-- Ringkasan Kegiatan -->
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-file-alt text-blue-500 mr-1"></i> Ringkasan Kegiatan
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm leading-relaxed">
                    {{ $laporan->ringkasan_kegiatan }}
                </div>
            </div>

            <!-- Nilai & Catatan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> Nilai Kinerja
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        @if($laporan->nilai_kinerja)
                            <span class="text-2xl font-bold text-blue-600">{{ $laporan->nilai_kinerja }}</span>
                            <span class="text-gray-500">/ 100</span>
                        @else
                            <span class="text-gray-400">Belum dinilai</span>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-flag-checkered text-blue-500 mr-1"></i> Status Laporan
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        @if($laporan->status_laporan == 'final')
                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-sm">
                                <i class="fas fa-check-circle"></i> Final
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-sm">
                                <i class="fas fa-edit"></i> Draft
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Catatan Pembimbing -->
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-sticky-note text-blue-500 mr-1"></i> Catatan Pembimbing
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm">
                    {{ $laporan->catatan_pembimbing ?? 'Tidak ada catatan' }}
                </div>
            </div>

            <!-- Pembimbing -->
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user-tie text-blue-500 mr-1"></i> Dibuat oleh
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm">
                    {{ $laporan->pembimbing->pengguna->nama ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 flex justify-between">
            <span class="text-xs text-gray-400">
                Dibuat: {{ \Carbon\Carbon::parse($laporan->created_at)->format('d/m/Y H:i') }}
            </span>
            <span class="text-xs text-gray-400">
                Terakhir diupdate: {{ \Carbon\Carbon::parse($laporan->updated_at)->format('d/m/Y H:i') }}
            </span>
        </div>
    </div>

    <div class="mt-4">
        @if(Auth::user()->role == 'guru')
            <a href="{{ route('laporan.guru') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Laporan
            </a>
        @else
            <a href="{{ route('laporan.index') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Laporan
            </a>
        @endif
    </div>
</div>
@endsection