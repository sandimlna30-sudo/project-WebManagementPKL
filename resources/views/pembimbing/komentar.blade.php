@extends('layouts.admin')

@section('title', 'Komentar Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-comment text-blue-500 mr-2"></i> Komentar dari Guru
        </h1>
        <p class="text-gray-600">Komentar dan catatan dari guru pembimbing sekolah</p>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        @forelse($komentar as $k)
        <div class="border-b border-gray-200 py-4 last:border-0">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user-circle text-gray-400"></i>
                        <span class="font-semibold text-gray-800">{{ $k->guru->nama ?? 'Guru' }}</span>
                        <span class="text-xs text-gray-400">({{ $k->siswa->pengguna->nama ?? 'Siswa' }})</span>
                    </div>
                    <p class="text-gray-700 mt-1">{{ $k->komentar }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::parse($k->created_at)->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div>
                    @if($k->status == 'aktif')
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock"></i> Baru
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                            <i class="fas fa-check"></i> Dibaca
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">Belum ada komentar dari guru</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ url('/dashboard') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection