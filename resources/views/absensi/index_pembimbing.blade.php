@extends('layouts.admin')

@section('title', 'Validasi Absensi PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-camera text-blue-500 mr-2"></i> Validasi Absensi Siswa PKL
    </h1>
    <p class="text-gray-600">Lihat dan validasi absensi siswa (datang & pulang)</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto Masuk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto Pulang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($absensi as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user-circle text-gray-400"></i>
                            <span class="font-medium text-gray-900 text-sm">{{ $a->siswa->pengguna->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        {{ $a->jam_masuk ?? '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($a->foto_masuk)
                            <button onclick="showFoto('{{ asset($a->foto_masuk) }}')" 
                                    class="text-blue-500 hover:text-blue-700 transition">
                                <i class="fas fa-camera"></i> Lihat
                            </button>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                        {{ $a->jam_pulang ?? '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($a->foto_pulang)
                            <button onclick="showFoto('{{ asset($a->foto_pulang) }}')" 
                                    class="text-blue-500 hover:text-blue-700 transition">
                                <i class="fas fa-camera"></i> Lihat
                            </button>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($a->status_validasi == 'pending')
                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock"></i> Pending
                            </span>
                        @elseif($a->status_validasi == 'disetujui')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                <i class="fas fa-check-circle"></i> Disetujui
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                <i class="fas fa-times-circle"></i> Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($a->status_validasi == 'pending')
                            <div class="flex items-center gap-2">
                                <form action="{{ route('absensi.validasi', $a->id_absensi) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_validasi" value="disetujui">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm transition">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('absensi.validasi', $a->id_absensi) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_validasi" value="ditolak">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm transition" onclick="return confirm('Yakin menolak absensi ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                        <i class="fas fa-camera text-4xl mb-2 block"></i>
                        <p>Belum ada data absensi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-1">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<!-- Modal Foto -->
<div id="fotoModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center">
    <div class="relative">
        <img id="modalFoto" class="max-w-[90vw] max-h-[90vh] rounded-lg shadow-lg">
        <button onclick="closeModal()" class="absolute top-2 right-2 text-white text-3xl hover:text-gray-300">&times;</button>
    </div>
</div>

<script>
function showFoto(src) {
    document.getElementById('modalFoto').src = src;
    document.getElementById('fotoModal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('fotoModal').classList.add('hidden');
}
</script>
@endsection