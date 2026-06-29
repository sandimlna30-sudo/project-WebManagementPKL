@extends('layouts.admin')

@section('title', 'Laporan Perkembangan PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Laporan Perkembangan PKL</h1>
    <p class="text-gray-600">Laporan perkembangan siswa PKL dari pembimbing</p>
</div>

<div class="mb-4">
    <a href="{{ route('laporan.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition">
        + Buat Laporan Baru
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($laporan as $l)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-medium text-gray-900">{{ $l->siswa->pengguna->nama ?? '-' }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-600">{{ $l->periode_laporan }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($l->tgl_laporan)->format('d/m/Y') }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($l->nilai_kinerja)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ $l->nilai_kinerja }}</span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $l->status_laporan }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('laporan.show', $l->id_laporan) }}" 
                    class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                    <a href="{{ route('laporan.edit', $l->id_laporan) }}" 
                    class="text-yellow-600 hover:text-yellow-900 mr-3">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('laporan.destroy', $l->id_laporan) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin hapus laporan ini?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                    <div class="text-4xl mb-2">📭</div>
                    <p>Belum ada laporan</p>
                    <a href="{{ route('laporan.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">+ Buat laporan pertama</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard-koordinator') }}" class="text-gray-500 hover:text-gray-700">← Kembali ke Dashboard</a>
</div>
@endsection