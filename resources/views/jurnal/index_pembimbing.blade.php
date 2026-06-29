@extends('layouts.admin')

@section('title', 'Verifikasi Jurnal PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Verifikasi Jurnal Siswa PKL</h1>
    <p class="text-gray-600">Periksa dan verifikasi jurnal harian siswa</p>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hasil</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($jurnal as $j)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-medium text-gray-900">{{ $j->siswa->pengguna->nama ?? '-' }}</span>
                </td>
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-800 max-w-xs truncate">{{ Str::limit($j->kegiatan, 60) }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-600 max-w-xs truncate">{{ Str::limit($j->hasil_kegiatan, 50) ?? '-' }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($j->status_verifikasi == 'pending')
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                    @elseif($j->status_verifikasi == 'disetujui')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle"></i> Disetujui
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle"></i> Ditolak
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-500 max-w-xs truncate">{{ $j->catatan_pembimbing ?? '-' }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    @if($j->status_verifikasi == 'pending')
                        <form method="POST" action="{{ route('jurnal.verifikasi', $j->id_jurnal) }}" class="inline-block mr-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status_verifikasi" value="disetujui">
                            <input type="hidden" name="catatan_pembimbing" value="">
                            <button type="submit" class="text-green-600 hover:text-green-900">
                                <i class="fas fa-check-circle"></i> Setujui
                            </button>
                        </form>
                        <button onclick="showRejectForm({{ $j->id_jurnal }})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-times-circle"></i> Tolak
                        </button>
                        
                        <!-- Form tolak (hidden) -->
                        <form id="reject-form-{{ $j->id_jurnal }}" method="POST" action="{{ route('jurnal.verifikasi', $j->id_jurnal) }}" class="hidden">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status_verifikasi" value="ditolak">
                            <input type="text" name="catatan_pembimbing" placeholder="Alasan ditolak" class="mt-2 p-1 border rounded text-sm">
                            <button type="submit" class="text-red-600">Kirim</button>
                        </form>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                    <i class="fas fa-book-open text-4xl mb-2 block"></i>
                    <p>Belum ada data jurnal</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard-koordinator') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<script>
function showRejectForm(id) {
    var form = document.getElementById('reject-form-' + id);
    form.classList.toggle('hidden');
}
</script>
@endsection