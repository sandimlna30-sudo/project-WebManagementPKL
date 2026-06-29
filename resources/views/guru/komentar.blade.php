@extends('layouts.admin')

@section('title', 'Komentar Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-comment text-blue-500 mr-2"></i> Kirim Komentar & Catatan
        </h1>
        <p class="text-gray-600">Berikan komentar dan catatan untuk siswa PKL</p>
    </div>

    <!-- Form Kirim Komentar -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-pen text-blue-500 mr-2"></i> Kirim Komentar Baru
        </h3>
        <form method="POST" action="{{ route('komentar.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-user text-blue-500 mr-1"></i> Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="id_siswa" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id_siswa }}">{{ $s->pengguna->nama }} ({{ $s->asal_sekolah ?? '-' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">
                    <i class="fas fa-comment-dots text-blue-500 mr-1"></i> Komentar <span class="text-red-500">*</span>
                </label>
                <textarea name="komentar" rows="4" 
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Tulis komentar atau catatan untuk siswa..."></textarea>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
                <i class="fas fa-paper-plane"></i> Kirim Komentar
            </button>
        </form>
    </div>

    <!-- Daftar Komentar yang Dikirim -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="font-semibold text-gray-800 mb-4">
            <i class="fas fa-history text-blue-500 mr-2"></i> Riwayat Komentar yang Dikirim
        </h3>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @forelse($komentar as $k)
        <div class="border-b border-gray-200 py-4 last:border-0">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold text-gray-800">
                        <i class="fas fa-user-circle text-gray-400 mr-2"></i>
                        {{ $k->siswa->pengguna->nama ?? '-' }}
                    </p>
                    <p class="text-gray-700 mt-1">{{ $k->komentar }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::parse($k->created_at)->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div>
                    @if($k->status == 'sudah_dibaca')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle"></i> Sudah Dibaca
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock"></i> Belum Dibaca
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">Belum ada komentar yang dikirim</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('dashboard.guru') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection