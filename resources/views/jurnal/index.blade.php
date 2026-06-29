@extends('layouts.admin')

@section('title', 'Jurnal Harian PKL')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Jurnal Harian PKL</h1>
    <p class="text-gray-600">Catat kegiatan harian selama PKL</p>
</div>

<div class="mb-4">
    <a href="{{ route('jurnal.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition inline-flex items-center gap-2">
        <i class="fas fa-plus-circle"></i> Tulis Jurnal
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hasil</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($jurnal as $j)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-800">{{ Str::limit($j->kegiatan, 80) }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="text-sm text-gray-600">{{ Str::limit($j->hasil_kegiatan, 60) ?? '-' }}</p>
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
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('jurnal.edit', $j->id_jurnal) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('jurnal.destroy', $j->id_jurnal) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin hapus jurnal ini?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                    <i class="fas fa-book-open text-4xl mb-2 block"></i>
                    <p>Belum ada jurnal</p>
                    <a href="{{ route('jurnal.create') }}" class="text-blue-500 hover:underline mt-2 inline-block">
                        <i class="fas fa-plus-circle"></i> Tulis jurnal pertama
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ url('/dashboard-siswa') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>
@endsection